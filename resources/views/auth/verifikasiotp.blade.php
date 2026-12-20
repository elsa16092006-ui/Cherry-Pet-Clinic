@extends('layouts.auth')

@section('judul', 'Verifikasi Email - Cherry Pet Clinic')

@section('isi')
<div class="auth-card">
    <h1 class="auth-judul">Verifikasi Email</h1>
    <p class="auth-subjudul">Masukkan kode verifikasi yang telah dikirim ke email Anda.</p>

    <!-- Pesan Mode Simulasi -->
    <div style="background: #fff3cd; color: #856404; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center;">
        Kode OTP (mode simulasi): <strong>48213</strong>
    </div>

    <!-- Countdown Timer -->
    <div style="text-align: center; margin-bottom: 20px; font-size: 14px; color: #5A6472;">
        Kode akan berakhir dalam: <strong id="countdown">05:00</strong>
    </div>

    <!-- Pesan Error -->
    @if ($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center;">
            {{ $errors->first('otp') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verifikasi.otp.proses') }}" id="form-otp">
        @csrf

        <div class="otp-container">
            <input type="text" maxlength="1" class="form-input otp-input" name="otp[]" required
                oninput="if(this.nextElementSibling) this.nextElementSibling.focus()"
                onkeydown="if(event.key==='Backspace'&&!this.value&&this.previousElementSibling)this.previousElementSibling.focus()">
            <input type="text" maxlength="1" class="form-input otp-input" name="otp[]" required
                oninput="if(this.nextElementSibling) this.nextElementSibling.focus()"
                onkeydown="if(event.key==='Backspace'&&!this.value&&this.previousElementSibling)this.previousElementSibling.focus()">
            <input type="text" maxlength="1" class="form-input otp-input" name="otp[]" required
                oninput="if(this.nextElementSibling) this.nextElementSibling.focus()"
                onkeydown="if(event.key==='Backspace'&&!this.value&&this.previousElementSibling)this.previousElementSibling.focus()">
            <input type="text" maxlength="1" class="form-input otp-input" name="otp[]" required
                oninput="if(this.nextElementSibling) this.nextElementSibling.focus()"
                onkeydown="if(event.key==='Backspace'&&!this.value&&this.previousElementSibling)this.previousElementSibling.focus()">
            <input type="text" maxlength="1" class="form-input otp-input" name="otp[]" required
                oninput="if(this.nextElementSibling) this.nextElementSibling.focus()"
                onkeydown="if(event.key==='Backspace'&&!this.value&&this.previousElementSibling)this.previousElementSibling.focus()">
        </div>

        <button type="submit" class="tombol-masuk" id="btn-verifikasi">Verifikasi</button>

        <!-- Kirim Ulang Kode -->
        <div style="text-align: center; margin-top: 15px;">
            <a href="#" class="link-kirim-ulang" onclick="kirimUlang(); return false;">Kirim Ulang Kode</a>
        </div>
    </form>
</div>

<style>
    .otp-container { display: flex; gap: 10px; justify-content: center; margin-bottom: 20px; }
    .otp-input { width: 50px; height: 50px; text-align: center; font-size: 20px; font-weight: bold; }
    .link-kirim-ulang {
        color: #5A6472; font-size: 14px; font-weight: 500;
        text-decoration: none; cursor: pointer; transition: color 0.2s;
    }
    .link-kirim-ulang:hover { color: #B35463; text-decoration: underline; }
</style>

{{-- SCRIPT DI SINI, di dalam section, bukan @push --}}
<script>
    (function () {
        let waktu = 300;
        const countdownEl = document.getElementById('countdown');
        const btnVerifikasi = document.getElementById('btn-verifikasi');

        if (!countdownEl) {
            console.warn('Elemen #countdown nggak ketemu');
            return;
        }

        function updateCountdown() {
            const menit = Math.floor(waktu / 60);
            const detik = waktu % 60;
            countdownEl.textContent =
                String(menit).padStart(2, '0') + ':' + String(detik).padStart(2, '0');

            if (waktu <= 0) {
                countdownEl.textContent = '00:00';
                countdownEl.style.color = '#B35463';
                if (btnVerifikasi) {
                    btnVerifikasi.disabled = true;
                    btnVerifikasi.style.opacity = '0.5';
                    btnVerifikasi.style.cursor = 'not-allowed';
                }
                document.querySelectorAll('.otp-input').forEach(i => i.disabled = true);
            } else {
                waktu--;
            }
        }

        setInterval(updateCountdown, 1000);

        window.kirimUlang = function () {
            location.reload();
        };
    })();
</script>
@endsection