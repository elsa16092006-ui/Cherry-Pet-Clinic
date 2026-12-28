@if(session('notifikasi'))
    <div class="notif-wrapper" id="notif-flash">
        <div class="notif-box">
            <div class="notif-ikon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="notif-isi">
                <div class="notif-judul">{{ session('notifikasi.title') }}</div>
                <div class="notif-sub">{{ session('notifikasi.message') }}</div>
            </div>
            <button type="button" class="notif-tutup" onclick="document.getElementById('notif-flash').remove()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
            </button>
        </div>
    </div>

    <style>
        .notif-wrapper { position: fixed; top: 20px; right: 20px; z-index: 1000; animation: notif-masuk .3s ease; }
        @keyframes notif-masuk { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .notif-box { background: #fff; border: 1px solid #CBD6EA; border-radius: 12px; padding: 14px 18px; display: flex; align-items: flex-start; gap: 12px; box-shadow: 0 6px 20px rgba(0,0,0,.08); min-width: 280px; max-width: 360px; }
        .notif-ikon { width: 28px; height: 28px; border-radius: 50%; background: #E1F3E6; color: #1F6B3A; display: grid; place-items: center; flex-shrink: 0; }
        .notif-isi { flex: 1; }
        .notif-judul { font-size: 14px; font-weight: 600; color: #2F3B52; }
        .notif-sub { font-size: 12px; color: #667388; margin-top: 2px; }
        .notif-tutup { background: none; border: none; color: #667388; cursor: pointer; padding: 2px; display: grid; place-items: center; flex-shrink: 0; }
        .notif-tutup:hover { color: #2F3B52; }
    </style>

    <script>
        setTimeout(function() {
            var n = document.getElementById('notif-flash');
            if (n) n.remove();
        }, 5000);
    </script>
@endif