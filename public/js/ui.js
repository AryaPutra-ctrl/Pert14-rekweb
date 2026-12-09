/* =====================================================================
   ui.js : interaksi ringan tanpa dependensi
   Taruh di: public/js/ui.js  (dimuat dengan <script defer>)
   Fitur: hitung naik angka, cari/filter/urut tabel, dialog konfirmasi,
          loading tombol, pratinjau harga, penghitung karakter,
          sapaan & jam dashboard.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    /* ---------- Hitung naik ---------- */
    function countUp(el) {
        const target = parseFloat(el.dataset.count);
        if (Number.isNaN(target)) return;
        const fmt = el.dataset.format === 'rupiah' ? rupiah : (n) => Math.round(n).toLocaleString('id-ID');
        if (reduceMotion || target === 0) { el.textContent = fmt(target); return; }
        const t0 = performance.now();
        const dur = 900;
        const tick = (now) => {
            const p = Math.min((now - t0) / dur, 1);
            el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    /* ---------- Tabel: cari, filter, urut ---------- */
    function enhanceTable(root) {
        const body = $('tbody', root);
        const rows = $$('tbody tr[data-row]', root);
        if (!body || !rows.length) return;

        const search = $('[data-search]', root);
        const select = $('[data-filter-select]', root);
        const chips = $$('[data-chip]', root);
        const label = $('[data-result-label]', root);
        const none = $('[data-no-match]', root);
        const total = rows.length;
        let status = 'all';

        function apply() {
            const q = (search ? search.value : '').trim().toLowerCase();
            const grp = select ? select.value : '';
            let shown = 0;
            rows.forEach((r) => {
                const ok =
                    (!q || r.dataset.text.includes(q)) &&
                    (!grp || r.dataset.group === grp) &&
                    (status === 'all' || r.dataset.status === status);
                r.hidden = !ok;
                if (ok) { shown += 1; const no = $('[data-no]', r); if (no) no.textContent = shown; }
            });
            if (label) label.textContent = shown === total ? total + ' data' : shown + ' dari ' + total + ' data';
            if (none) none.hidden = shown !== 0;
        }

        if (search) {
            search.addEventListener('input', apply);
            search.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && search.value) { search.value = ''; apply(); }
            });
        }
        if (select) select.addEventListener('change', apply);
        chips.forEach((chip) => chip.addEventListener('click', () => {
            status = chip.dataset.chip;
            chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
            apply();
        }));

        const heads = $$('th[data-sort]', root);
        heads.forEach((th) => {
            th.tabIndex = 0;
            const run = () => {
                const dir = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
                heads.forEach((o) => o.removeAttribute('aria-sort'));
                th.setAttribute('aria-sort', dir);
                const idx = th.cellIndex;
                const numeric = th.dataset.type === 'num';
                const val = (r) => {
                    const c = r.cells[idx];
                    const v = c.dataset.value !== undefined ? c.dataset.value : c.textContent.trim();
                    return numeric ? (parseFloat(v) || 0) : v.toLowerCase();
                };
                const sorted = rows.slice().sort((a, b) => {
                    const x = val(a), y = val(b);
                    const c = numeric ? x - y : String(x).localeCompare(String(y), 'id');
                    return dir === 'ascending' ? c : -c;
                });
                const anchor = none && none.parentNode === body ? none : null;
                sorted.forEach((r) => { r.style.animation = 'none'; body.insertBefore(r, anchor); });
                apply();
            };
            th.addEventListener('click', run);
            th.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); run(); }
            });
        });

        // Pintasan: tekan "/" untuk fokus ke kolom cari
        if (search) {
            document.addEventListener('keydown', (e) => {
                const tag = (document.activeElement && document.activeElement.tagName) || '';
                if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(tag)) { e.preventDefault(); search.focus(); }
            });
        }
        apply();
    }

    /* ---------- Dialog konfirmasi ---------- */
    function confirmDialog({ title, text, label }) {
        if (typeof document.createElement('dialog').showModal !== 'function') return Promise.resolve(window.confirm(text || title));

        return new Promise((resolve) => {
            const dlg = document.createElement('dialog');
            dlg.className = 'ui-dialog';
            dlg.setAttribute('aria-labelledby', 'ui-dlg-title');

            const icon = document.createElement('div');
            icon.className = 'ui-dialog-icon';
            icon.innerHTML = '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>';

            const h = document.createElement('h3');
            h.id = 'ui-dlg-title';
            h.textContent = title || 'Hapus data?';
            const p = document.createElement('p');
            p.textContent = text || 'Tindakan ini tidak dapat dibatalkan.';

            const actions = document.createElement('div');
            actions.className = 'ui-dialog-actions';
            const cancel = document.createElement('button');
            cancel.type = 'button'; cancel.className = 'ui-btn ui-btn-ghost'; cancel.textContent = 'Batal';
            const ok = document.createElement('button');
            ok.type = 'button'; ok.className = 'ui-btn ui-btn-solid-danger'; ok.textContent = label || 'Hapus';
            actions.append(cancel, ok);

            dlg.append(icon, h, p, actions);
            document.body.appendChild(dlg);

            const done = (v) => { dlg.close(); dlg.remove(); resolve(v); };
            cancel.addEventListener('click', () => done(false));
            ok.addEventListener('click', () => done(true));
            dlg.addEventListener('cancel', (e) => { e.preventDefault(); done(false); });
            dlg.addEventListener('click', (e) => { if (e.target === dlg) done(false); });

            dlg.showModal();
            cancel.focus();
        });
    }

    /* ---------- Submit: konfirmasi + loading + cegah dobel klik ---------- */
    document.addEventListener('submit', (e) => {
        const f = e.target;
        if (!(f instanceof HTMLFormElement)) return;

        if (f.hasAttribute('data-confirm') && !f.dataset.confirmed) {
            e.preventDefault();
            confirmDialog({
                title: f.dataset.confirmTitle,
                text: f.dataset.confirmText,
                label: f.dataset.confirmLabel,
            }).then((yes) => {
                if (yes) { f.dataset.confirmed = '1'; f.requestSubmit(); }
            });
            return;
        }

        if (f.dataset.submitting) { e.preventDefault(); return; }
        f.dataset.submitting = '1';
        const btn = e.submitter || $('button[type="submit"]', f);
        if (btn) setTimeout(() => btn.classList.add('is-loading'), 0);
    });

    // Tombol "kembali" di browser: pulihkan keadaan form
    window.addEventListener('pageshow', (ev) => {
        if (!ev.persisted) return;
        $$('form[data-submitting]').forEach((f) => { delete f.dataset.submitting; delete f.dataset.confirmed; });
        $$('.ui-btn.is-loading').forEach((b) => b.classList.remove('is-loading'));
    });

    /* ---------- Toast: tombol tutup ---------- */
    $$('.ui-toast [data-close]').forEach((b) => b.addEventListener('click', () => b.closest('.ui-toast').remove()));

    /* ---------- Pratinjau harga & penghitung karakter ---------- */
    $$('[data-money]').forEach((input) => {
        const out = input.closest('.ui-field').querySelector('[data-money-preview]');
        const upd = () => {
            // hanya angka; yang dikirim ke server tetap angka murni (mis. 10000)
            const digits = input.value.replace(/\D/g, '');
            if (input.value !== digits) input.value = digits;
            if (!out) return;
            const v = parseInt(digits, 10);
            out.innerHTML = Number.isFinite(v) && v > 0
                ? 'Tampil sebagai <strong>' + rupiah(v) + '</strong>'
                : 'Masukkan harga dalam rupiah.';
        };
        input.addEventListener('input', upd);
        upd();
    });

    /* ---------- Upload gambar: seret & lepas, pratinjau, validasi ---------- */
    $$('[data-dropzone]').forEach((zone) => {
        const input = $('[data-dropzone-input]', zone);
        const empty = $('[data-dropzone-empty]', zone);
        const box = $('[data-dropzone-preview]', zone);
        const img = $('[data-dropzone-img]', zone);
        const name = $('[data-dropzone-name]', zone);
        const size = $('[data-dropzone-size]', zone);
        const err = zone.parentElement.querySelector('[data-dropzone-error]');
        const maxBytes = (parseFloat(zone.dataset.maxMb) || 2) * 1024 * 1024;
        const okTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const current = zone.dataset.current || '';
        let objectUrl = null;

        const fmtSize = (b) => (b >= 1048576 ? (b / 1048576).toFixed(2) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB');
        const showError = (msg) => { if (err) { err.textContent = msg; err.hidden = !msg; } zone.classList.toggle('is-invalid', !!msg); };
        const reset = () => {
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
            input.value = '';
            if (current) {
                img.src = current; name.textContent = 'Gambar saat ini'; size.textContent = 'Pilih file baru untuk menggantinya';
                box.hidden = false; empty.hidden = true; zone.classList.add('has-image');
            } else {
                box.hidden = true; empty.hidden = false; zone.classList.remove('has-image');
            }
        };
        const show = (file) => {
            if (!okTypes.includes(file.type)) { input.value = ''; showError('Format harus JPG, PNG, atau GIF.'); return; }
            if (file.size > maxBytes) { input.value = ''; showError('Ukuran gambar maksimal 2 MB (file ini ' + fmtSize(file.size) + ').'); return; }
            showError('');
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            img.src = objectUrl; name.textContent = file.name; size.textContent = fmtSize(file.size);
            box.hidden = false; empty.hidden = true; zone.classList.add('has-image');
        };

        input.addEventListener('change', () => { if (input.files[0]) show(input.files[0]); else reset(); });
        $('[data-dropzone-clear]', zone).addEventListener('click', () => { showError(''); reset(); });

        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.add('is-drag'); }));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.remove('is-drag'); }));
        zone.addEventListener('drop', (e) => {
            const file = e.dataTransfer.files[0];
            if (!file) return;
            const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
            show(file);
        });

        reset();
    });

    $$('[data-counter]').forEach((input) => {
        const out = input.closest('.ui-field').querySelector('[data-counter-out]');
        const max = parseInt(input.getAttribute('maxlength'), 10) || 255;
        if (!out) return;
        const upd = () => {
            out.textContent = input.value.length + '/' + max;
            out.classList.toggle('is-near', input.value.length > max * 0.9);
        };
        input.addEventListener('input', upd);
        upd();
    });

    /* ---------- Sapaan & jam (dashboard) ---------- */
    const greet = $('[data-greeting]');
    if (greet) {
        const h = new Date().getHours();
        greet.textContent = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 19 ? 'Selamat sore' : 'Selamat malam';
    }
    const clock = $('[data-clock]');
    if (clock) {
        const date = $('[data-clock-date]', clock);
        const time = $('[data-clock-time]', clock);
        const draw = () => {
            const n = new Date();
            if (date) date.textContent = n.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            if (time) time.textContent = n.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
        };
        draw();
        setInterval(draw, 15000);
    }

    /* ---------- Mulai ---------- */
    $$('[data-count]').forEach(countUp);
    $$('[data-table]').forEach(enhanceTable);
})();
