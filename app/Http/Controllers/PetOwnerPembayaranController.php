<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PetOwnerPembayaranController extends Controller
{
    private function resolveTagihan(string $key): Tagihan
    {
        return Tagihan::query()
            ->where('id_tagihan', $key)
            ->orWhere('kode_pembayaran', $key)
            ->firstOrFail();
    }

    private function tagihanKey(Tagihan $tagihan): string
    {
        return (string) ($tagihan->kode_pembayaran ?: $tagihan->id_tagihan);
    }

    private function latestPembayaran(Tagihan $tagihan): ?Pembayaran
    {
        $table = (new Pembayaran())->getTable();
        $fk = Schema::hasColumn($table, 'id_tagihan') ? 'id_tagihan' : 'tagihan_id';
        $orderCol = Schema::hasColumn($table, 'id_pembayaran') ? 'id_pembayaran' : (new Pembayaran())->getKeyName();

        return Pembayaran::query()
            ->where($fk, $tagihan->id_tagihan)
            ->orderByDesc($orderCol)
            ->first();
    }

    private function generateNoTransaksi(Tagihan $tagihan): string
    {
        $base = $tagihan->kode_pembayaran ?: 'CPC-' . now()->format('Ymd') . '-' . $tagihan->id_tagihan;
        return 'TRX-' . $base . '-' . strtoupper(Str::random(4));
    }

    public function show(string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);
        $invoice->load([
            'detailTindakan.layanan',
            'detailObat.barang',
        ]);

        return view('pet-owner.pembayaran.show', [
            'tagihan' => $invoice,
        ]);
    }

    public function bayar(Request $request, string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:qris,transfer_bca,cash'],
        ]);

        DB::transaction(function () use ($invoice, $validated) {
            $pembayaranModel = new Pembayaran();
            $table = $pembayaranModel->getTable();
            $fk = Schema::hasColumn($table, 'id_tagihan') ? 'id_tagihan' : 'tagihan_id';

            $total = (float) ($invoice->total_tagihan ?? 0);
            $statusBayar = $validated['metode_pembayaran'] === 'cash' ? 'menunggu_kasir' : 'pending';

            $pembayaran = Pembayaran::query()
                ->where($fk, $invoice->id_tagihan)
                ->latest($pembayaranModel->getKeyName())
                ->first() ?? new Pembayaran();

            $pembayaran->{$fk} = $invoice->id_tagihan;

            if (Schema::hasColumn($table, 'no_transaksi') && empty($pembayaran->no_transaksi)) {
                $pembayaran->no_transaksi = $this->generateNoTransaksi($invoice);
            }

            if (Schema::hasColumn($table, 'metode_pembayaran')) {
                $pembayaran->metode_pembayaran = $validated['metode_pembayaran'];
            } elseif (Schema::hasColumn($table, 'metode')) {
                $pembayaran->metode = $validated['metode_pembayaran'];
            }

            if (Schema::hasColumn($table, 'nominal')) {
                $pembayaran->nominal = $total;
            } elseif (Schema::hasColumn($table, 'jumlah_bayar')) {
                $pembayaran->jumlah_bayar = $total;
            } elseif (Schema::hasColumn($table, 'total_bayar')) {
                $pembayaran->total_bayar = $total;
            }

            if (Schema::hasColumn($table, 'waktu_bayar') && empty($pembayaran->waktu_bayar)) {
                $pembayaran->waktu_bayar = now();
            }

            if (Schema::hasColumn($table, 'status_pembayaran')) {
                $pembayaran->status_pembayaran = $statusBayar;
            } elseif (Schema::hasColumn($table, 'status')) {
                $pembayaran->status = $statusBayar;
            }

            $pembayaran->save();

            $tagihanTable = $invoice->getTable();
            $statusSekarang = strtolower((string) $invoice->status_tagihan);
            if (Schema::hasColumn($tagihanTable, 'status_tagihan') && !str_contains($statusSekarang, 'lunas')) {
                $invoice->update(['status_tagihan' => 'menunggu_bayar']);
            }
        });

        $key = $this->tagihanKey($invoice);

        if ($validated['metode_pembayaran'] === 'cash') {
            return redirect()->route('owner.pembayaran.instruksi', [
                'tagihan' => $key,
                'metode' => 'cash',
            ]);
        }

        return redirect()->route('owner.pembayaran.instruksi', [
            'tagihan' => $key,
        ]);
    }

    public function instruksi(Request $request, string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);
        $pembayaran = $this->latestPembayaran($invoice);

        $metodeDb = $pembayaran?->metode_pembayaran ?? $pembayaran?->metode ?? 'qris';
        $metode = $request->query('metode', $metodeDb);

        return view('pet-owner.pembayaran.instruksi', [
            'tagihan' => $invoice,
            'pembayaran' => $pembayaran,
            'metode' => $metode,
        ]);
    }

    public function konfirmasiSimulasi(string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);

        DB::transaction(function () use ($invoice) {
            $pembayaran = $this->latestPembayaran($invoice);
            if ($pembayaran) {
                $table = $pembayaran->getTable();
                $updates = [];

                if (Schema::hasColumn($table, 'status_pembayaran')) {
                    $updates['status_pembayaran'] = 'lunas';
                } elseif (Schema::hasColumn($table, 'status')) {
                    $updates['status'] = 'lunas';
                }

                if (Schema::hasColumn($table, 'waktu_bayar')) {
                    $updates['waktu_bayar'] = now();
                }

                if (Schema::hasColumn($table, 'tgl_bayar')) {
                    $updates['tgl_bayar'] = now();
                } elseif (Schema::hasColumn($table, 'dibayar_pada')) {
                    $updates['dibayar_pada'] = now();
                }

                if ($updates !== []) {
                    $pembayaran->update($updates);
                }
            }

            if (Schema::hasColumn($invoice->getTable(), 'status_tagihan')) {
                $invoice->update(['status_tagihan' => 'lunas']);
            }
        });

        return redirect()->route('owner.pembayaran.berhasil', [
            'tagihan' => $this->tagihanKey($invoice),
        ]);
    }

    public function berhasil(string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);
        $pembayaran = $this->latestPembayaran($invoice);

        return view('pet-owner.pembayaran.berhasil', [
            'tagihan' => $invoice,
            'pembayaran' => $pembayaran,
        ]);
    }

    public function eReceipt(string $tagihan)
    {
        $invoice = $this->resolveTagihan($tagihan);
        $invoice->load([
            'detailTindakan.layanan',
            'detailObat.barang',
        ]);
        $pembayaran = $this->latestPembayaran($invoice);

        return view('pet-owner.pembayaran.e-receipt', [
            'tagihan' => $invoice,
            'pembayaran' => $pembayaran,
        ]);
    }
}