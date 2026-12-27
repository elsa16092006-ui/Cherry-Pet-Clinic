{{-- MOCKUP: tidak dipakai. Hanya dipanggil dari create.blade.php (orphan). --}}
<div class="modal-overlay" id="modal-sukses" style="display: none;">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModalSukses()" aria-label="Tutup">
            <i data-lucide="x"></i>
        </button>

        <div class="modal-sukses-icon">
            <i data-lucide="check-circle"></i>
        </div>

        <h3 id="modal-sukses-title">Operasi Berhasil!</h3>
        <p id="modal-sukses-message">Data telah berhasil disimpan.</p>

        <div class="modal-actions">
            <button class="btn-primary" onclick="tutupModalSukses()">Tutup</button>
        </div>
    </div>
</div>