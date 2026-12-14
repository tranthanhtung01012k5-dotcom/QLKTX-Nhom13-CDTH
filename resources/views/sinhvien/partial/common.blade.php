{{-- Thành phần dùng chung cho các trang sinh viên: thông báo flash + CSS/JS bổ sung. --}}
@once
@push('styles')
<style>
    /* Thông báo kết quả */
    .al { display: flex; gap: 10px; align-items: flex-start; padding: 13px 16px; border-radius: 14px; margin-bottom: 16px; border: 1px solid var(--line); background: var(--card); border-left-width: 5px; }
    .al.ok { border-left-color: var(--ok); }
    .al.bad { border-left-color: var(--bad); }
    .al.warn { border-left-color: var(--acc); }
    .al b { display: block; }

    a.chip { text-decoration: none; color: inherit; display: inline-block; }
    .chip.on { color: #fff; }
    .chip small { color: inherit; opacity: .8; }
    .chip.off { opacity: .45; cursor: default; }
    .pg { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; margin: 18px 0 4px; }

    .sec-h { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
    .sec-h h2 { margin: 0; }
    .ln { display: flex; justify-content: space-between; gap: 14px; padding: 9px 0; border-bottom: 1px dashed var(--line); }
    .ln:last-child { border-bottom: 0; }
    .ln.tot { font-weight: 800; font-size: 17px; border-top: 2px solid var(--line); border-bottom: 0; margin-top: 4px; padding-top: 12px; }
    .rw .g1 b { word-break: break-word; }
    .rw .am { font-weight: 800; white-space: nowrap; }
    .stat-sub { font-size: 12.5px; color: var(--mut); }
    .thumb { max-width: min(100%, 360px); max-height: 280px; border-radius: 14px; border: 1px solid var(--line); display: block; margin-top: 8px; object-fit: contain; background: var(--bg); }
    .note { font-size: 13px; color: var(--mut); background: var(--pri2); padding: 10px 14px; border-radius: 12px; margin-bottom: 12px; }
    .lock { opacity: .6; }
    .req::after { content: " *"; color: var(--bad); }
    .inline-form { display: inline; margin: 0; }
    .b.d { background: color-mix(in srgb, var(--bad) 14%, transparent); color: var(--bad); }
    .b[disabled] { opacity: .5; cursor: not-allowed; transform: none; filter: none; }
    [data-panel][hidden] { display: none !important; }
    .opt small { display: block; }
    textarea { resize: vertical; min-height: 96px; }
    .pill-row { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    .ct-text { white-space: pre-line; line-height: 1.7; }

    @media print {
        .student-aside, .student-header, .student-footer, .no-print, .tabs { display: none !important; }
        main { margin: 0 !important; max-width: none !important; padding: 0 !important; }
        body { background: #fff; }
        .c { box-shadow: none; border-color: #bbb; }
        :root { padding: 0; }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        // ----- Mở / đóng hộp thoại -----
        document.addEventListener('click', function (e) {
            var opener = e.target.closest('[data-open-dialog]');
            if (opener) {
                var dlg = document.getElementById(opener.getAttribute('data-open-dialog'));
                if (dlg && dlg.showModal) {
                    // Cho phép đổ dữ liệu vào hộp thoại từ thuộc tính data-fill-*
                    dlg.querySelectorAll('[data-fill]').forEach(function (el) {
                        var src = opener.querySelector('[data-src="' + el.getAttribute('data-fill') + '"]');
                        if (src) { el.innerHTML = src.innerHTML; }
                    });
                    dlg.showModal();
                }
                return;
            }
            var closer = e.target.closest('[data-close-dialog]');
            if (closer) { var d = closer.closest('dialog'); if (d) d.close(); return; }
            if (e.target.tagName === 'DIALOG') {      // bấm ra ngoài hộp thoại
                var r = e.target.getBoundingClientRect();
                if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Tự mở hộp thoại khi form bên trong vừa có lỗi kiểm tra dữ liệu
            var auto = document.querySelector('dialog[data-auto-open]');
            if (auto && auto.showModal) auto.showModal();

            // ----- Tab theo URL hash -----
            document.querySelectorAll('[data-tabs]').forEach(function (box) {
                var buttons = box.querySelectorAll('[data-tab]');
                var names = Array.prototype.map.call(buttons, function (b) { return b.getAttribute('data-tab'); });
                function show(name) {
                    if (names.indexOf(name) === -1) name = names[0];
                    buttons.forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-tab') === name); b.setAttribute('aria-selected', b.getAttribute('data-tab') === name); });
                    document.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== name; });
                }
                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var n = b.getAttribute('data-tab');
                        show(n);
                        if (history.replaceState) history.replaceState(null, '', '#' + n);
                    });
                });
                window.addEventListener('hashchange', function () { show(location.hash.slice(1)); });
                show(location.hash.slice(1));
            });

            // ----- Xem trước ảnh khi chọn tệp -----
            document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
                var box = document.getElementById(input.getAttribute('data-preview'));
                if (!box) return;
                input.addEventListener('change', function () {
                    box.innerHTML = '';
                    var f = input.files && input.files[0];
                    if (!f) return;
                    var fig = document.createElement('figure');
                    if (f.type.indexOf('image/') === 0) {
                        var img = document.createElement('img'); img.src = URL.createObjectURL(f); img.alt = 'Ảnh đã chọn'; fig.appendChild(img);
                    } else {
                        var s = document.createElement('small'); s.textContent = '📄 ' + f.name; fig.appendChild(s);
                    }
                    var x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Bỏ tệp đã chọn');
                    x.addEventListener('click', function () { input.value = ''; box.innerHTML = ''; });
                    fig.appendChild(x); box.appendChild(fig);
                });
            });

            // ----- Chống bấm gửi form nhiều lần -----
            document.querySelectorAll('form[data-once]').forEach(function (f) {
                f.addEventListener('submit', function () {
                    f.querySelectorAll('button:not([type]), button[type=submit], input[type=submit]').forEach(function (b) { setTimeout(function () { b.disabled = true; }, 0); });
                });
            });
        });
    })();
</script>
@endpush
@endonce

@if (session('success'))
    <div class="al ok" role="status"><span>✅</span><div>{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="al bad" role="alert"><span>⚠️</span><div>{{ session('error') }}</div></div>
@endif
@if ($errors->any() || $errors->matkhau->any())
    <div class="al warn" role="alert"><span>📝</span><div><b>Chưa thể lưu thay đổi.</b>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</div></div>
@endif
