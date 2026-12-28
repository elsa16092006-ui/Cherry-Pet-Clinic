<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Staff;
use App\Models\Pendaftaran;


class AuthController extends Controller
{
    public function tampilkanLogin()    { return view('auth.login'); }
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    public function tampilkanDaftar()   { return view('auth.daftar'); }
    public function prosesDaftar(Request $request)
    {
        // 1. Validasi input
        $validasi = $request->validate([
            'nama_klinik' => 'required|string|max:255',
            'nama_staff' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'no_hp' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. Simpan ke database
        $staff = Staff::create([
            'nama_klinik' => $validasi['nama_klinik'],
            'nama_staff' => $validasi['nama_staff'],
            'email' => $validasi['email'],
            'no_hp' => $validasi['no_hp'],
            'password_hash' => Hash::make($validasi['password']),
            'role' => 'admin',
            'email_terverifikasi' => true,
        ]);

        // 3. Auto-login
        Auth::login($staff);

        // 4. Arahkan ke Dashboard
        return redirect()->route('dashboard');
    }

    public function tampilkanLupaSandi(){ return view('auth.lupasandi'); }
    public function prosesLupaSandi(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Generate kode OTP random 5 digit
        $otp = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);

        session([
            'reset_email' => $request->email,
            'otp_code'    => $otp,
            'otp_expiry'  => time() + 300, // berlaku 5 menit
            'otp_verified' => false,
        ]);

        return redirect()->route('verifikasi.otp');
    }

    public function kirimUlangOtp()
    {
        // Bikin kode BARU + reset masa berlaku
        $otp = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        session([
            'otp_code'     => $otp,
            'otp_expiry'   => time() + 300,
            'otp_verified' => false,
        ]);
        return redirect()->route('verifikasi.otp');
    }

    public function tampilkanVerifikasi(){ return view('auth.verifikasiotp'); }
    public function prosesVerifikasiOtp(Request $request)
    {
        if (time() > session('otp_expiry', 0)) {
            return back()->withErrors([
                'otp' => 'Kode sudah kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        $otpInput = implode('', $request->input('otp', []));

        if ($otpInput === session('otp_code')) {
            session(['otp_verified' => true]);
            return redirect()->route('reset.sandi');
        }

        return back()->withErrors([
            'otp' => 'Kode OTP salah. Silakan coba lagi.',
        ]);
    }

    public function tampilkanReset()    { return view('auth.resetsandi'); }
    public function prosesResetSandi(Request $request)
    {
        if (!session('otp_verified')) {
            return redirect()->route('lupa.sandi')->withErrors([
                'email' => 'Anda belum menyelesaikan verifikasi.',
            ]);
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Kata sandi dan ulangi tidak cocok.',
        ]);

        $staff = Staff::where('email', session('reset_email'))->first();

        if (!$staff) {
            return back()->withErrors([
                'password' => 'Akun tidak ditemukan.',
            ]);
        }

        $staff->password_hash = Hash::make($request->password);
        $staff->save();

        session()->forget(['reset_email', 'otp_code', 'otp_expiry', 'otp_verified']);

        return redirect()->route('sukses');
    }

    public function tampilkanSukses()   { return view('auth.sukses'); }
               public function dashboard()
    {
        \Carbon\Carbon::setLocale('id');

        $pendaftaranBaru = Pendaftaran::where('sumber', 'online')
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $antreanHariIni = Pendaftaran::with(['hewan.pemilik', 'dokter', 'layanan', 'antrian'])
            ->where('status', 'Diterima')
            ->whereHas('antrian', function ($qa) {
                $qa->where('status_antrean', '!=', 'Selesai');
            })
            ->orderBy('id_pendaftaran', 'asc')
            ->get();

        // Hitung pasien selesai periksa yang belum punya tagihan
        $perluDibuatTagihan = \App\Models\Pemeriksaan::whereNotNull('waktu_selesai')
            ->doesntHave('tagihan')
            ->count();

        // Hitung barang yang stoknya menipis (sesuaikan nama kolom jika berbeda)
        $stokMenipis = \App\Models\Barang::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count();


        $kontrolTerlambat = \App\Models\KontrolUlang::terlambat()->count();

        return view('admin.dashboard', compact(
            'pendaftaranBaru',
            'antreanHariIni',
            'perluDibuatTagihan',
            'stokMenipis',
            'kontrolTerlambat'
        ));
    }




    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}