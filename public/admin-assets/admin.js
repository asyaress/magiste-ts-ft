/* ==========================================================
   Admin Panel JS — tanpa dependensi selain jQuery/Bootstrap (untuk modal).
   Fitur: upload drag & drop + optimasi gambar di browser (resize, crop rasio,
   kualitas, format WebP), Media Library picker, bulk upload, submit AJAX dengan
   progress bar, validasi inline, toggle status, urut drag & drop, pencarian tabel,
   peringatan perubahan belum disimpan, Ctrl+S untuk simpan.
   ========================================================== */
(function () {
    'use strict';

    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* ---------------- Helpers ---------------- */
    function fmtBytes(b) {
        if (b == null || isNaN(b)) return '-';
        if (b < 1024) return b + ' B';
        if (b < 1048576) return (b / 1024).toFixed(b < 10240 ? 1 : 0) + ' KB';
        return (b / 1048576).toFixed(2) + ' MB';
    }
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
    function typeLabel(mime, name) {
        var m = (mime || '').split('/')[1] || (name || '').split('.').pop() || '';
        return m.replace('jpeg', 'jpg').replace('svg+xml', 'svg').toUpperCase();
    }
    function toast(msg, type) {
        if (!msg) return;
        type = type || 'ok';
        var icon = { ok: 'fa-check-circle', err: 'fa-exclamation-circle', info: 'fa-info-circle' }[type];
        var el = document.createElement('div');
        el.className = 'toastx ' + type;
        el.innerHTML = '<i class="fas ' + icon + '"></i><div>' + esc(msg) + '</div>';
        document.getElementById('toasts').appendChild(el);
        setTimeout(function () { el.style.transition = 'opacity .3s'; el.style.opacity = 0; setTimeout(function () { el.remove(); }, 300); }, type === 'err' ? 6000 : 3500);
    }
    window.adminToast = toast;

    function topProgress(p) {
        var bar = document.getElementById('progressTop');
        bar.style.width = p + '%';
        if (p >= 100) setTimeout(function () { bar.style.width = 0; }, 400);
    }

    function request(method, url, body, opts) {
        opts = opts || {};
        return new Promise(function (resolve, reject) {
            var xhr = new XMLHttpRequest();
            xhr.open(method, url);
            xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');
            if (body && !(body instanceof FormData)) {
                xhr.setRequestHeader('Content-Type', 'application/json');
                body = JSON.stringify(body);
            }
            if (opts.onProgress) xhr.upload.onprogress = function (e) { if (e.lengthComputable) opts.onProgress(e.loaded, e.total); };
            xhr.onload = function () {
                var data = null;
                try { data = JSON.parse(xhr.responseText); } catch (e) { }
                (xhr.status >= 200 && xhr.status < 300 ? resolve : reject)({ status: xhr.status, data: data || {} });
            };
            xhr.onerror = function () { reject({ status: 0, data: { message: 'Koneksi terputus. Periksa internet lalu coba lagi.' } }); };
            xhr.send(body || null);
        });
    }

    /* ---------------- Flash & sidebar ---------------- */
    document.addEventListener('DOMContentLoaded', function () {
        var stored = sessionStorage.getItem('adm-flash');
        if (stored) { sessionStorage.removeItem('adm-flash'); toast(stored, 'ok'); }
        if (window.ADMIN && ADMIN.flash) toast(ADMIN.flash, 'ok');
        if (window.ADMIN && ADMIN.errors && ADMIN.errors.length) toast(ADMIN.errors.join(' • '), 'err');
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-side-toggle]')) document.body.classList.toggle('side-open');
        else if (document.body.classList.contains('side-open') && !e.target.closest('#sidebar')) document.body.classList.remove('side-open');
    });

    /* ==========================================================
       Pengolahan gambar di browser
       ========================================================== */
    var OPTIMIZABLE = /^image\/(jpeg|png|webp)$/;

    function loadImage(src) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () { resolve(img); };
            img.onerror = reject;
            img.src = src;
        });
    }

    /**
     * s = { optimize, maxWidth, quality, format, ratio, pos }
     * return { file, width, height, changed }
     */
    function processImage(file, s) {
        var url = URL.createObjectURL(file);
        return loadImage(url).then(function (img) {
            var W = img.naturalWidth, H = img.naturalHeight;
            if (!s.optimize || !OPTIMIZABLE.test(file.type)) {
                URL.revokeObjectURL(url);
                return { file: file, width: W, height: H, origW: W, origH: H, changed: false };
            }
            var sx = 0, sy = 0, sw = W, sh = H;
            if (s.ratio && s.ratio !== 'free') {
                var p = s.ratio.split(':'), aspect = p[0] / p[1];
                if (W / H > aspect) {
                    sw = Math.round(H * aspect);
                    sx = s.pos === 'start' ? 0 : s.pos === 'end' ? W - sw : Math.round((W - sw) / 2);
                } else {
                    sh = Math.round(W / aspect);
                    sy = s.pos === 'start' ? 0 : s.pos === 'end' ? H - sh : Math.round((H - sh) / 2);
                }
            }
            var max = parseInt(s.maxWidth, 10) || 0;
            var scale = max && sw > max ? max / sw : 1;
            var dw = Math.round(sw * scale), dh = Math.round(sh * scale);
            var mime = s.format === 'original' ? file.type : 'image/' + s.format;

            var canvas = document.createElement('canvas');
            canvas.width = dw; canvas.height = dh;
            var ctx = canvas.getContext('2d');
            if (mime === 'image/jpeg') { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, dw, dh); }
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(img, sx, sy, sw, sh, 0, 0, dw, dh);
            URL.revokeObjectURL(url);

            return new Promise(function (resolve) {
                canvas.toBlob(function (blob) {
                    var geometryChanged = dw !== W || dh !== H;
                    // Tidak ada keuntungan? pakai file asli.
                    if (!blob || (!geometryChanged && mime === file.type && blob.size >= file.size)) {
                        return resolve({ file: file, width: W, height: H, origW: W, origH: H, changed: false });
                    }
                    var ext = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' }[blob.type] || 'jpg';
                    var base = file.name.replace(/\.[^.]+$/, '');
                    resolve({
                        file: new File([blob], base + '.' + ext, { type: blob.type, lastModified: Date.now() }),
                        width: dw, height: dh, origW: W, origH: H, changed: true
                    });
                }, mime, s.quality / 100);
            });
        }).catch(function () {
            URL.revokeObjectURL(url);
            return { file: file, width: null, height: null, changed: false };
        });
    }

    function setInputFiles(input, files) {
        var dt = new DataTransfer();
        files.forEach(function (f) { dt.items.add(f); });
        input.files = dt.files;
    }

    function readSettings(root) {
        var get = function (k) { var el = root.querySelector('[data-set="' + k + '"]'); return el ? (el.type === 'checkbox' ? el.checked : el.value) : null; };
        return {
            optimize: get('optimize') !== false,
            maxWidth: get('maxWidth') || 0,
            quality: parseInt(get('quality') || 82, 10),
            format: get('format') || 'webp',
            ratio: get('ratio') || 'free',
            pos: get('pos') || 'center'
        };
    }
    function bindSettings(root, onChange) {
        var key = 'adm-up:' + (root.dataset.preset || 'default');
        var saved = {};
        try { saved = JSON.parse(localStorage.getItem(key) || '{}'); } catch (e) { }
        $$('[data-set]', root).forEach(function (el) {
            var k = el.dataset.set;
            if (saved[k] !== undefined && !root.dataset.lockRatio) {
                if (el.type === 'checkbox') el.checked = saved[k]; else el.value = saved[k];
            }
            var out = root.querySelector('[data-out="' + k + '"]');
            var sync = function () { if (out) out.textContent = el.value; };
            sync();
            el.addEventListener('input', sync);
            el.addEventListener('change', function () {
                var s = readSettings(root);
                try { localStorage.setItem(key, JSON.stringify(s)); } catch (e) { }
                onChange(s);
            });
        });
        // Jangan tandai form "berubah" hanya karena pengaturan
        $$('[data-set]', root).forEach(function (el) { el.setAttribute('data-no-dirty', ''); });
    }

    /* ==========================================================
       Komponen upload tunggal  (.up[data-upload])
       ========================================================== */
    function initUpload(root) {
        var input = root.querySelector('input[type=file]');
        var lib = root.querySelector('[data-lib]');
        var rem = root.querySelector('[data-remove]');
        var img = root.querySelector('.up-preview img');
        var tag = root.querySelector('.up-tag');
        var details = root.querySelector('.up-details');
        var warn = root.querySelector('.up-warn');
        var err = root.querySelector('.up-err');
        var settings = root.querySelector('.up-settings');
        var btnRemove = root.querySelector('[data-act="remove"]');
        var maxBytes = (parseFloat(root.dataset.maxMb) || 10) * 1048576;
        var minWidth = parseInt(root.dataset.minWidth || 0, 10);
        var current = root.dataset.current || '';
        var original = null, token = 0;

        function showError(msg) { err.textContent = msg || ''; err.classList.toggle('show', !!msg); }
        function row(k, v) { return '<div class="row-d"><div class="k">' + k + '</div><div class="v">' + v + '</div></div>'; }
        function warnings(list) { warn.innerHTML = list.map(function (w) { return '<i class="fas fa-exclamation-triangle mr-1"></i>' + w; }).join('<br>'); warn.classList.toggle('show', list.length > 0); }

        function showCurrent() {
            root.classList.remove('removed');
            if (!current) { root.classList.remove('has-file'); details.innerHTML = ''; warnings([]); return; }
            root.classList.add('has-file');
            img.src = root.dataset.currentUrl;
            tag.textContent = 'Gambar saat ini';
            btnRemove.innerHTML = '<i class="fas fa-trash-alt mr-1"></i>Hapus';
            var name = current.split('/').pop();
            details.innerHTML = row('File', esc(name)) + row('Info', '<span data-cur-info>memuat…</span>');
            loadImage(root.dataset.currentUrl).then(function (im) {
                var info = im.naturalWidth + ' × ' + im.naturalHeight + ' px · ' + typeLabel('', name);
                fetch(root.dataset.currentUrl, { method: 'HEAD' }).then(function (r) {
                    var len = r.headers.get('content-length');
                    var el = details.querySelector('[data-cur-info]');
                    if (el) el.textContent = info + (len ? ' · ' + fmtBytes(+len) : '');
                    var w = [];
                    if (len && +len > 1048576) w.push('File ini cukup besar (' + fmtBytes(+len) + '). Upload ulang agar dioptimasi otomatis dan website lebih cepat.');
                    warnings(w);
                }).catch(function () { var el = details.querySelector('[data-cur-info]'); if (el) el.textContent = info; });
            }).catch(function () { var el = details.querySelector('[data-cur-info]'); if (el) el.textContent = 'tidak dapat dimuat'; });
        }

        function handle(file) {
            showError('');
            if (!file) return;
            var accept = (input.getAttribute('accept') || 'image/*');
            if (!/^image\//.test(file.type)) return showError('Format tidak didukung: ' + (file.type || file.name) + '. Gunakan JPG, PNG, WebP, GIF, atau SVG.');
            if (file.size > maxBytes * 4) return showError('File terlalu besar (' + fmtBytes(file.size) + '). Maksimal ' + fmtBytes(maxBytes * 4) + ' sebelum dioptimasi.');
            original = file;
            lib.value = '';
            rem.value = '';
            run();
        }

        function run() {
            if (!original) return;
            var my = ++token;
            root.classList.add('busy', 'has-file');
            var s = readSettings(root);
            processImage(original, s).then(function (res) {
                if (my !== token) return;
                root.classList.remove('busy', 'removed');
                if (res.file.size > maxBytes) {
                    showError('Hasil masih ' + fmtBytes(res.file.size) + ' (maks ' + fmtBytes(maxBytes) + '). Turunkan "Lebar maksimal" atau "Kualitas".');
                }
                setInputFiles(input, [res.file]);
                img.src = URL.createObjectURL(res.file);
                tag.textContent = res.changed ? 'Pratinjau hasil optimasi' : 'File baru';
                btnRemove.innerHTML = '<i class="fas fa-undo mr-1"></i>Batal';
                var saved = original.size ? Math.round((1 - res.file.size / original.size) * 100) : 0;
                var pill = res.changed ? '<span class="save-pill ' + (saved < 0 ? 'bad' : '') + '">' + (saved >= 0 ? 'hemat ' + saved + '%' : '+' + (-saved) + '%') + '</span>' : '';
                details.innerHTML =
                    row('Nama file', esc(original.name)) +
                    row('File asli', fmtBytes(original.size) + (res.origW ? ' · ' + res.origW + ' × ' + res.origH + ' px' : '') + ' · ' + typeLabel(original.type, original.name)) +
                    row('Akan diupload', '<b>' + fmtBytes(res.file.size) + '</b>' + (res.width ? ' · ' + res.width + ' × ' + res.height + ' px' : '') + ' · ' + typeLabel(res.file.type, res.file.name) + pill) +
                    (s.ratio !== 'free' && s.optimize && OPTIMIZABLE.test(original.type) ? row('Crop', 'Rasio ' + s.ratio + ' (' + { start: 'atas/kiri', center: 'tengah', end: 'bawah/kanan' }[s.pos] + ')') : '');
                var w = [];
                if (minWidth && res.width && res.width < minWidth) w.push('Lebar ' + res.width + ' px lebih kecil dari rekomendasi ' + minWidth + ' px — gambar bisa terlihat buram.');
                if (res.file.size > 1048576) w.push('Ukuran > 1 MB. Pertimbangkan format WebP atau kualitas lebih rendah.');
                if (!OPTIMIZABLE.test(original.type)) w.push('File ' + typeLabel(original.type) + ' diupload apa adanya (tidak dioptimasi).');
                warnings(w);
                markDirty(root.closest('form'));
            });
        }

        function clearNew() {
            original = null; token++;
            setInputFiles(input, []);
            lib.value = '';
            showError('');
            showCurrent();
        }

        function useLibrary(item) {
            original = null; token++;
            setInputFiles(input, []);
            lib.value = item.path;
            rem.value = '';
            root.classList.add('has-file');
            root.classList.remove('removed');
            img.src = item.url;
            tag.textContent = 'Dari Media Library';
            btnRemove.innerHTML = '<i class="fas fa-undo mr-1"></i>Batal';
            details.innerHTML = row('File', esc(item.name)) + row('Info', (item.width ? item.width + ' × ' + item.height + ' px · ' : '') + fmtBytes(item.size) + ' · ' + item.ext.toUpperCase()) +
                row('Dipakai juga di', item.used_by.length ? esc(item.used_by.join(', ')) : '<span class="text-muted">belum dipakai</span>');
            warnings(minWidth && item.width && item.width < minWidth ? ['Lebar ' + item.width + ' px lebih kecil dari rekomendasi ' + minWidth + ' px.'] : []);
            markDirty(root.closest('form'));
        }

        // Klik area kosong untuk memilih file
        root.querySelector('.up-drop').addEventListener('click', function (e) {
            if (e.target.closest('[data-act]')) return;
            if (!root.classList.contains('has-file')) input.click();
        });
        root.querySelector('.up-drop').addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
        });
        input.addEventListener('change', function () {
            if (input.files[0] && input.files[0] !== original) handle(input.files[0]);
        });
        ['dragenter', 'dragover'].forEach(function (ev) {
            root.addEventListener(ev, function (e) { if (e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types, 'Files') > -1) { e.preventDefault(); root.classList.add('dragging'); } });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            root.addEventListener(ev, function (e) { if (ev === 'dragleave' && root.contains(e.relatedTarget)) return; root.classList.remove('dragging'); });
        });
        root.addEventListener('drop', function (e) {
            if (!e.dataTransfer.files.length) return;
            e.preventDefault();
            handle(e.dataTransfer.files[0]);
        });
        root.querySelector('.up-drop').addEventListener('paste', function (e) {
            var f = Array.prototype.find.call(e.clipboardData.files || [], function (x) { return /^image\//.test(x.type); });
            if (f) { e.preventDefault(); handle(f); }
        });

        root.addEventListener('click', function (e) {
            var b = e.target.closest('[data-act]');
            if (!b) return;
            e.preventDefault();
            var act = b.dataset.act;
            if (act === 'pick') input.click();
            if (act === 'library') openMediaPicker(useLibrary);
            if (act === 'settings') settings.classList.toggle('open');
            if (act === 'remove') {
                if (original || lib.value) return clearNew();
                if (current && !root.classList.contains('removed')) {
                    if (root.dataset.required) return showError('Gambar ini wajib ada. Pilih gambar pengganti terlebih dahulu.');
                    rem.value = '1';
                    root.classList.add('removed');
                    tag.textContent = 'Akan dihapus saat disimpan';
                    b.innerHTML = '<i class="fas fa-undo mr-1"></i>Batalkan hapus';
                    markDirty(root.closest('form'));
                } else if (current) {
                    rem.value = '';
                    showCurrent();
                }
            }
        });

        bindSettings(root, function () { if (original) run(); });
        showCurrent();
        root._uploadError = showError;
    }

    /* ==========================================================
       Bulk upload  ([data-bulk])
       ========================================================== */
    function initBulk(root) {
        var input = root.querySelector('input[type=file]');
        var list = root.querySelector('.bulk-list');
        var summary = root.querySelector('[data-bulk-summary]');
        var withTitles = root.hasAttribute('data-bulk-titles');
        var max = parseInt(root.dataset.max || 30, 10);
        var items = []; // {orig, res, title}

        function render() {
            list.innerHTML = '';
            items.forEach(function (it, i) {
                var el = document.createElement('div');
                el.className = 'bulk-item';
                el.innerHTML = '<button type="button" class="rm" title="Buang"><i class="fas fa-times"></i></button>' +
                    '<img alt="">' +
                    '<div class="meta">' + (withTitles ? '<input class="form-control" name="titles[]" placeholder="Judul">' : '') +
                    '<div class="text-truncate" title="' + esc(it.orig.name) + '">' + esc(it.orig.name) + '</div>' +
                    '<div>' + (it.res ? fmtBytes(it.orig.size) + ' → <b>' + fmtBytes(it.res.file.size) + '</b>' + (it.res.width ? ' · ' + it.res.width + '×' + it.res.height : '') : 'memproses…') + '</div></div>';
                el.querySelector('img').src = it.preview;
                if (withTitles) {
                    var t = el.querySelector('input');
                    t.value = it.title;
                    t.addEventListener('input', function () { it.title = t.value; });
                }
                el.querySelector('.rm').addEventListener('click', function () { items.splice(i, 1); sync(); render(); });
                list.appendChild(el);
            });
            var total = items.reduce(function (a, it) { return a + (it.res ? it.res.file.size : 0); }, 0);
            var orig = items.reduce(function (a, it) { return a + it.orig.size; }, 0);
            summary.innerHTML = items.length ? '<b>' + items.length + '</b> file · total ' + fmtBytes(total) + (orig > total ? ' <span class="save-pill">hemat ' + Math.round((1 - total / orig) * 100) + '%</span>' : '') : 'Belum ada file dipilih.';
            root.classList.toggle('has-items', items.length > 0);
        }
        function sync() {
            setInputFiles(input, items.filter(function (it) { return it.res; }).map(function (it) { return it.res.file; }));
        }
        function add(files) {
            Array.prototype.forEach.call(files, function (f) {
                if (!/^image\//.test(f.type) && !root.hasAttribute('data-allow-any')) return toast('Dilewati (bukan gambar): ' + f.name, 'info');
                if (items.length >= max) return toast('Maksimal ' + max + ' file per upload.', 'info');
                var it = { orig: f, res: null, preview: URL.createObjectURL(f), title: f.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ') };
                items.push(it);
                processImage(f, readSettings(root)).then(function (res) { it.res = res; sync(); render(); });
            });
            render();
        }
        function reprocess() {
            items.forEach(function (it) { it.res = null; processImage(it.orig, readSettings(root)).then(function (res) { it.res = res; sync(); render(); }); });
            render();
        }

        var picker = document.createElement('input');
        picker.type = 'file'; picker.multiple = true; picker.accept = input.getAttribute('accept') || 'image/*';
        picker.addEventListener('change', function () { add(picker.files); picker.value = ''; });
        root.querySelector('.up-drop').addEventListener('click', function () { picker.click(); });
        ['dragenter', 'dragover'].forEach(function (ev) { root.addEventListener(ev, function (e) { e.preventDefault(); root.classList.add('dragging'); }); });
        ['dragleave', 'drop'].forEach(function (ev) { root.addEventListener(ev, function () { root.classList.remove('dragging'); }); });
        root.addEventListener('drop', function (e) { e.preventDefault(); add(e.dataTransfer.files); });

        bindSettings(root, reprocess);
        root._bulkReady = function () {
            if (!items.length) { toast('Pilih minimal satu file dulu.', 'err'); return false; }
            if (items.some(function (it) { return !it.res; })) { toast('Tunggu, gambar masih diproses…', 'info'); return false; }
            return true;
        };
        render();
    }

    /* ==========================================================
       Media Library picker
       ========================================================== */
    var mediaCache = null, pickerCb = null, pickerSel = null;
    function openMediaPicker(cb) {
        pickerCb = cb; pickerSel = null;
        document.getElementById('mediaPickerUse').disabled = true;
        var grid = document.getElementById('mediaPickerGrid');
        $('#mediaPicker').modal('show');
        if (mediaCache) return renderPicker();
        grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><i class="fas fa-spinner fa-spin"></i>Memuat media…</div>';
        fetch(ADMIN.mediaJson + '?type=image', { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { mediaCache = d; renderPicker(); })
            .catch(function () { grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1">Gagal memuat media.</div>'; });
    }
    function renderPicker() {
        var q = document.getElementById('mediaPickerSearch').value.toLowerCase();
        var grid = document.getElementById('mediaPickerGrid');
        var rows = mediaCache.filter(function (m) { return !q || m.name.toLowerCase().indexOf(q) > -1; });
        if (!rows.length) { grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><i class="fas fa-images"></i><b>Tidak ada gambar</b>Upload dulu di menu Media Library.</div>'; return; }
        grid.innerHTML = rows.map(function (m, i) {
            return '<button type="button" class="m-item" data-i="' + mediaCache.indexOf(m) + '">' +
                '<div class="im"><img loading="lazy" src="' + esc(m.url) + '" alt=""></div>' +
                '<div class="cap"><div class="nm" title="' + esc(m.name) + '">' + esc(m.name) + '</div>' +
                '<div class="mt">' + (m.width ? m.width + '×' + m.height + ' · ' : '') + fmtBytes(m.size) + '</div></div></button>';
        }).join('');
    }
    document.addEventListener('DOMContentLoaded', function () {
        var search = document.getElementById('mediaPickerSearch');
        if (!search) return;
        search.addEventListener('input', function () { if (mediaCache) renderPicker(); });
        document.getElementById('mediaPickerGrid').addEventListener('click', function (e) {
            var b = e.target.closest('.m-item'); if (!b) return;
            $$('.m-item.selected', this).forEach(function (x) { x.classList.remove('selected'); });
            b.classList.add('selected');
            pickerSel = mediaCache[b.dataset.i];
            document.getElementById('mediaPickerUse').disabled = false;
            document.getElementById('mediaPickerInfo').textContent = pickerSel.name + ' · ' + (pickerSel.width ? pickerSel.width + '×' + pickerSel.height + ' px · ' : '') + fmtBytes(pickerSel.size) + (pickerSel.used_by.length ? ' · dipakai di ' + pickerSel.used_by.join(', ') : '');
        });
        document.getElementById('mediaPickerGrid').addEventListener('dblclick', function (e) { if (e.target.closest('.m-item')) document.getElementById('mediaPickerUse').click(); });
        document.getElementById('mediaPickerUse').addEventListener('click', function () {
            if (pickerSel && pickerCb) pickerCb(pickerSel);
            $('#mediaPicker').modal('hide');
        });
    });

    /* ==========================================================
       Form: dirty tracking, AJAX submit + progress, error inline
       ========================================================== */
    function markDirty(form) {
        if (!form || !form.hasAttribute('data-track')) return;
        form._dirty = true;
        var bar = form.querySelector('.savebar');
        if (bar) bar.classList.add('is-dirty');
    }
    window.addEventListener('beforeunload', function (e) {
        if ($$('form[data-track]').some(function (f) { return f._dirty; })) { e.preventDefault(); e.returnValue = ''; }
    });
    document.addEventListener('input', function (e) {
        if (e.target.closest('[data-no-dirty]') || e.target.hasAttribute('data-no-dirty')) return;
        markDirty(e.target.closest('form[data-track]'));
    });
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            var form = document.querySelector('form[data-track]');
            if (form) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : form.submit(); }
        }
    });

    function clearErrors(form) {
        $$('.is-invalid', form).forEach(function (el) { el.classList.remove('is-invalid'); });
        $$('.invalid-feedback.js', form).forEach(function (el) { el.remove(); });
        $$('.up', form).forEach(function (u) { if (u._uploadError) u._uploadError(''); });
    }
    function showErrors(form, errors) {
        var first = null;
        Object.keys(errors).forEach(function (key) {
            var msg = errors[key][0];
            var base = key.split('.')[0];
            var up = form.querySelector('.up[data-name="' + base.replace(/_(library|filename|remove)$/, '') + '"]');
            if (up && up._uploadError) { up._uploadError(msg); first = first || up; return; }
            var bracket = key.split('.').map(function (p, i) { return i ? '[' + p + ']' : p; }).join('');
            var field = form.querySelector('[name="' + key + '"]') || form.querySelector('[name="' + bracket + '"]') || form.querySelector('[name="' + base + '[]"]');
            if (!field) { toast(msg, 'err'); return; }
            field.classList.add('is-invalid');
            var fb = document.createElement('div');
            fb.className = 'invalid-feedback js d-block';
            fb.textContent = msg;
            (field.closest('.input-group') || field).insertAdjacentElement('afterend', fb);
            first = first || field;
        });
        if (first) {
            var det = first.closest('details'); if (det) det.open = true;
            first.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (first.focus) setTimeout(function () { first.focus({ preventScroll: true }); }, 300);
        }
        toast('Periksa kembali isian yang ditandai merah.', 'err');
    }

    function fileBytes(fd) {
        var n = 0;
        fd.forEach(function (v) { if (v instanceof File) n += v.size; });
        return n;
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.hasAttribute('data-ajax') || !window.FormData) return;
        e.preventDefault();

        if (form.hasAttribute('data-confirm') && !form._confirmed) return askConfirm(form);
        form._confirmed = false;

        var bulk = form.querySelector('[data-bulk]');
        if (bulk && bulk._bulkReady && !bulk._bulkReady()) return;

        var fd = new FormData(form);
        if (e.submitter && e.submitter.name) fd.append(e.submitter.name, e.submitter.value);
        // Field pengaturan upload tidak perlu dikirim
        $$('[data-set]', form).forEach(function (el) { if (el.name) fd.delete(el.name); });

        var bytes = fileBytes(fd);
        var overlay = document.getElementById('uploadOverlay');
        var btns = $$('button[type=submit], button:not([type])', form);
        btns.forEach(function (b) { b.disabled = true; });
        clearErrors(form);
        topProgress(15);
        if (bytes > 0) {
            overlay.classList.add('show');
            document.getElementById('uploadTitle').textContent = 'Mengunggah file…';
            document.getElementById('uploadBar').style.width = '0';
            document.getElementById('uploadText').textContent = '0 dari ' + fmtBytes(bytes);
        }
        var started = Date.now();

        request('POST', form.action, fd, {
            onProgress: function (loaded, total) {
                var p = Math.round(loaded / total * 100);
                topProgress(Math.max(15, p * .9));
                if (!bytes) return;
                document.getElementById('uploadBar').style.width = p + '%';
                var sec = (Date.now() - started) / 1000, speed = loaded / Math.max(sec, .1);
                document.getElementById('uploadText').textContent = fmtBytes(loaded) + ' dari ' + fmtBytes(total) + ' · ' + p + '%' + (p < 100 ? ' · ±' + Math.ceil((total - loaded) / speed) + ' dtk lagi' : ' · memproses di server…');
            }
        }).then(function (res) {
            topProgress(100);
            form._dirty = false;
            var d = res.data;
            if (d.redirect && d.redirect.split('#')[0] !== location.href.split('#')[0]) {
                sessionStorage.setItem('adm-flash', d.message || 'Tersimpan.');
                location.href = d.redirect;
            } else if (form.hasAttribute('data-reload') || d.redirect) {
                sessionStorage.setItem('adm-flash', d.message || 'Tersimpan.');
                location.reload();
            } else {
                overlay.classList.remove('show');
                btns.forEach(function (b) { b.disabled = false; });
                toast(d.message || 'Tersimpan.');
            }
        }).catch(function (res) {
            topProgress(100);
            overlay.classList.remove('show');
            btns.forEach(function (b) { b.disabled = false; });
            if (res.status === 422 && res.data.errors) return showErrors(form, res.data.errors);
            if (res.status === 413) return toast('File terlalu besar untuk server. Kecilkan ukuran gambar lalu coba lagi.', 'err');
            if (res.status === 401) { return toast('Sesi login berakhir. Silakan masuk lagi (buka tab baru agar isian di sini tidak hilang).', 'err'); }
            if (res.status === 419) return toast('Sesi kedaluwarsa. Muat ulang halaman (data yang belum tersimpan akan hilang).', 'err');
            toast(res.data.message || ('Terjadi kesalahan (' + res.status + ').'), 'err');
        });
    });

    /* Konfirmasi hapus */
    var confirmForm = null;
    function askConfirm(form) {
        confirmForm = form;
        $('.modal.show').not('#confirmModal').modal('hide');
        document.getElementById('confirmText').textContent = form.dataset.confirm || 'Tindakan ini tidak dapat dibatalkan.';
        $('#confirmModal').modal('show');
    }
    document.addEventListener('DOMContentLoaded', function () {
        var yes = document.getElementById('confirmYes');
        if (!yes) return;
        yes.addEventListener('click', function () {
            $('#confirmModal').modal('hide');
            if (!confirmForm) return;
            var form = confirmForm; confirmForm = null;
            form._confirmed = true;
            var row = form.closest('[data-row]');
            if (form.hasAttribute('data-inline') && row) {
                form._confirmed = false;
                request('POST', form.action, new FormData(form)).then(function (res) {
                    row.style.transition = 'opacity .25s'; row.style.opacity = 0;
                    setTimeout(function () { row.remove(); document.dispatchEvent(new Event('rows-changed')); }, 250);
                    toast(res.data.message || 'Dihapus.');
                }).catch(function (res) { toast(res.data.message || 'Gagal menghapus.', 'err'); });
            } else {
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        });
    });

    /* ==========================================================
       Tabel: cari, filter, toggle status, urut drag & drop
       ========================================================== */
    function initTable(wrap) {
        var rows = function () { return $$('[data-row]', wrap); };
        var search = wrap.querySelector('[data-search]');
        var filters = $$('[data-filter]', wrap);
        var counter = wrap.querySelector('[data-count-rows]');
        var empty = wrap.querySelector('[data-no-result]');
        function apply() {
            var q = search ? search.value.trim().toLowerCase() : '';
            var shown = 0, all = rows();
            all.forEach(function (r) {
                var ok = !q || (r.dataset.text || r.textContent).toLowerCase().indexOf(q) > -1;
                filters.forEach(function (f) { if (f.value !== '' && r.dataset[f.dataset.filter] !== f.value) ok = false; });
                r.style.display = ok ? '' : 'none';
                if (ok) shown++;
            });
            if (counter) counter.textContent = shown === all.length ? all.length + ' data' : shown + ' dari ' + all.length + ' data';
            if (empty) empty.style.display = shown || !all.length ? 'none' : '';
            wrap.classList.toggle('is-filtered', shown !== all.length);
        }
        if (search) search.addEventListener('input', apply);
        filters.forEach(function (f) { f.addEventListener('change', apply); });
        document.addEventListener('rows-changed', apply);
        apply();

        // Toggle status
        wrap.addEventListener('change', function (e) {
            var t = e.target.closest('[data-toggle-url]');
            if (!t) return;
            t.disabled = true;
            request('POST', t.dataset.toggleUrl).then(function (res) {
                t.checked = res.data.active;
                var row = t.closest('[data-row]');
                if (row) row.dataset.status = res.data.active ? '1' : '0';
                var txt = t.closest('.switch').querySelector('.txt');
                if (txt) txt.textContent = res.data.active ? (t.dataset.on || 'Tampil') : (t.dataset.off || 'Disembunyikan');
                toast(res.data.message);
            }).catch(function (res) {
                t.checked = !t.checked;
                toast(res.data.message || 'Gagal mengubah status.', 'err');
            }).then(function () { t.disabled = false; });
        });

        // Urut drag & drop
        var body = wrap.querySelector('[data-reorder-url]');
        if (!body) return;
        var dragging = null;
        body.addEventListener('mousedown', function (e) {
            var h = e.target.closest('.drag-handle');
            var tr = e.target.closest('[data-row]');
            if (tr) tr.draggable = !!h;
        });
        body.addEventListener('dragstart', function (e) {
            if (wrap.classList.contains('is-filtered')) { e.preventDefault(); toast('Kosongkan pencarian/filter dulu untuk mengubah urutan.', 'info'); return; }
            dragging = e.target.closest('[data-row]');
            dragging.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', dragging.dataset.id);
        });
        body.addEventListener('dragover', function (e) {
            if (!dragging) return;
            e.preventDefault();
            var tr = e.target.closest('[data-row]');
            if (!tr || tr === dragging) return;
            var rect = tr.getBoundingClientRect();
            var after = e.clientY > rect.top + rect.height / 2;
            tr.parentNode.insertBefore(dragging, after ? tr.nextSibling : tr);
        });
        body.addEventListener('dragend', function () {
            if (!dragging) return;
            dragging.classList.remove('dragging');
            dragging.draggable = false;
            dragging = null;
            var ids = rows().map(function (r) { return r.dataset.id; });
            rows().forEach(function (r, i) { var n = r.querySelector('[data-order]'); if (n) n.textContent = i + 1; });
            request('POST', body.dataset.reorderUrl, { ids: ids }).then(function (res) { toast(res.data.message); })
                .catch(function () { toast('Gagal menyimpan urutan.', 'err'); });
        });
    }

    /* ==========================================================
       Lain-lain: slug preview, counter karakter, salin teks
       ========================================================== */
    function slugify(s) {
        return s.toString().normalize('NFKD').replace(/[̀-ͯ]/g, '').toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    }
    function initSlug(input) {
        var src = document.querySelector(input.dataset.slugFrom);
        var out = input.parentNode.parentNode.querySelector('.slug-preview b') || input.parentNode.querySelector('.slug-preview b');
        function upd() { if (out) out.textContent = slugify(input.value || (src ? src.value : '')) || '…'; input.placeholder = slugify(src ? src.value : '') || 'otomatis dari judul'; }
        if (src) src.addEventListener('input', upd);
        input.addEventListener('input', upd);
        upd();
    }
    function initCounter(el) {
        var max = parseInt(el.getAttribute('maxlength'), 10);
        var label = el.closest('.form-group') && el.closest('.form-group').querySelector('.counter');
        if (!label) return;
        function upd() { label.textContent = el.value.length + (max ? ' / ' + max : ''); label.classList.toggle('over', max && el.value.length > max * .95); }
        el.addEventListener('input', upd); upd();
    }
    document.addEventListener('click', function (e) {
        var c = e.target.closest('[data-copy]');
        if (!c) return;
        e.preventDefault();
        navigator.clipboard.writeText(c.dataset.copy).then(function () { toast('Disalin ke clipboard.'); });
    });

    document.addEventListener('DOMContentLoaded', function () {
        $$('[data-upload]').forEach(initUpload);
        $$('[data-bulk]').forEach(initBulk);
        $$('[data-table]').forEach(initTable);
        $$('[data-slug-from]').forEach(initSlug);
        $$('[data-count]').forEach(initCounter);
        $$('form[data-track]').forEach(function (f) { f._dirty = false; });
    });

    window.adminRequest = request;
    window.adminFmtBytes = fmtBytes;
    window.openMediaPicker = openMediaPicker;
})();

/* ==========================================================
   Editor teks sederhana ([data-rte]) & daftar berulang ([data-repeater])
   ========================================================== */
(function () {
    'use strict';
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    var TOOLS = [
        ['bold', 'fa-bold', 'Tebal (Ctrl+B)'], ['italic', 'fa-italic', 'Miring (Ctrl+I)'], ['underline', 'fa-underline', 'Garis bawah'],
        ['|'], ['h4', 'fa-heading', 'Subjudul'], ['insertUnorderedList', 'fa-list-ul', 'Daftar poin'], ['insertOrderedList', 'fa-list-ol', 'Daftar bernomor'],
        ['|'], ['link', 'fa-link', 'Sisipkan tautan'], ['unlink', 'fa-unlink', 'Hapus tautan'], ['removeFormat', 'fa-remove-format', 'Hapus format']
    ];

    function initRte(wrap) {
        if (wrap._rte) return;
        wrap._rte = true;
        var ta = wrap.querySelector('textarea');
        ta.hidden = true;
        var bar = document.createElement('div');
        bar.className = 'rte-bar';
        TOOLS.forEach(function (t) {
            if (t[0] === '|') { var s = document.createElement('span'); s.className = 'rte-sep'; bar.appendChild(s); return; }
            var b = document.createElement('button');
            b.type = 'button'; b.title = t[2]; b.dataset.cmd = t[0];
            b.innerHTML = '<i class="fas ' + t[1] + '"></i>';
            bar.appendChild(b);
        });
        var ed = document.createElement('div');
        ed.className = 'rte-area form-control';
        ed.contentEditable = 'true';
        ed.innerHTML = ta.value || '';
        ed.setAttribute('data-placeholder', ta.getAttribute('placeholder') || 'Tulis di sini…');
        ed.style.minHeight = (parseInt(ta.getAttribute('rows') || 5, 10) * 24) + 'px';
        wrap.appendChild(bar);
        wrap.appendChild(ed);

        function sync() {
            var html = ed.innerHTML.trim();
            if (ed.textContent.trim() === '' && !/<li/i.test(html)) html = '';
            ta.value = html;
            ta.dispatchEvent(new Event('input', { bubbles: true }));
            ed.classList.toggle('empty', html === '');
        }
        ed.addEventListener('input', sync);
        ed.addEventListener('paste', function (e) {
            // Tempel sebagai teks biasa agar format dari Word/website tidak ikut terbawa
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });
        bar.addEventListener('mousedown', function (e) { e.preventDefault(); });
        bar.addEventListener('click', function (e) {
            var b = e.target.closest('button'); if (!b) return;
            ed.focus();
            var cmd = b.dataset.cmd;
            if (cmd === 'h4') {
                var cur = document.queryCommandValue('formatBlock').toLowerCase();
                document.execCommand('formatBlock', false, cur === 'h4' ? 'p' : 'h4');
            } else if (cmd === 'link') {
                var url = prompt('Masukkan URL tautan (https://…, /halaman, atau mailto:…)', 'https://');
                if (url && url !== 'https://') document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            sync();
        });
        ed.classList.toggle('empty', !ta.value.trim());
    }

    function reindex(rep) {
        var rows = $$(':scope > [data-items] > [data-rep-row]', rep);
        rows.forEach(function (row, i) {
            $$('[data-rep-name]', row).forEach(function (el) {
                // Hanya field milik baris ini (bukan repeater bersarang)
                if (el.closest('[data-rep-row]') !== row) return;
                el.name = el.dataset.repName.replace('__i__', i);
            });
            $$('[data-rep-num]', row).forEach(function (el) { if (el.closest('[data-rep-row]') === row) el.textContent = i + 1; });
        });
        var max = parseInt(rep.dataset.max || 99, 10);
        var add = rep.querySelector(':scope > [data-rep-add]');
        if (add) add.disabled = rows.length >= max;
        var empty = rep.querySelector(':scope > [data-rep-empty]');
        if (empty) empty.style.display = rows.length ? 'none' : '';
    }

    function initRepeater(rep) {
        var items = rep.querySelector(':scope > [data-items]');
        var tpl = rep.querySelector(':scope > template');
        rep.addEventListener('click', function (e) {
            var b = e.target.closest('[data-rep-add],[data-rep-remove],[data-rep-up],[data-rep-down]');
            if (!b || b.closest('[data-repeater]') !== rep) return;
            e.preventDefault();
            var row = b.closest('[data-rep-row]');
            if (b.hasAttribute('data-rep-add')) {
                var frag = tpl.content.cloneNode(true);
                var newRow = frag.querySelector('[data-rep-row]');
                items.appendChild(frag);
                $$('[data-rte]', newRow).forEach(initRte);
                newRow.dispatchEvent(new CustomEvent('rep-added', { bubbles: true }));
                var first = newRow.querySelector('input:not([type=hidden]),select,textarea');
                if (first) first.focus();
            } else if (b.hasAttribute('data-rep-remove')) {
                var label = row.querySelector('[data-rep-label]');
                if (!confirm('Hapus ' + (label && label.value ? '"' + label.value + '"' : 'item ini') + '?')) return;
                row.remove();
            } else if (b.hasAttribute('data-rep-up') && row.previousElementSibling) {
                items.insertBefore(row, row.previousElementSibling);
            } else if (b.hasAttribute('data-rep-down') && row.nextElementSibling) {
                items.insertBefore(row.nextElementSibling, row);
            }
            reindex(rep);
            var form = rep.closest('form[data-track]');
            if (form) { form._dirty = true; var sb = form.querySelector('.savebar'); if (sb) sb.classList.add('is-dirty'); }
        });
        reindex(rep);
    }

    document.addEventListener('DOMContentLoaded', function () {
        $$('[data-rte]').forEach(initRte);
        $$('[data-repeater]').forEach(initRepeater);
    });
    window.initRte = initRte;
})();
