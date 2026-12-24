@php
    $oversizedErrors = [];
    if (isset($errors) && $errors->any()) {
        $fileFieldPrefixes = ['image', 'images', 'attachment', 'attachments', 'all_images', 'file'];
        foreach ($errors->getMessages() as $field => $messages) {
            $isFileField = false;
            foreach ($fileFieldPrefixes as $fp) {
                if ($field === $fp || str_starts_with($field, $fp . '.')) {
                    $isFileField = true;
                    break;
                }
            }
            foreach ($messages as $msg) {
                $isSizeMessage = (bool) preg_match('/maksimal\s*\d+\s*mb|kilobytes|failed to upload|gagal diunggah|terlalu besar|melebihi batas/i', (string) $msg);
                if ($isSizeMessage && ($isFileField || !preg_match('/foto\s+produk\s+dapat\s+diunggah/i', (string) $msg))) {
                    // Skip "Maksimal 5 foto produk dapat diunggah." (count rule, not MB size rule)
                    if (!in_array($msg, $oversizedErrors, true)) {
                        $oversizedErrors[] = (string) $msg;
                    }
                }
            }
        }
    }
@endphp

<script>
(function() {
    if (window.__pojokFileUploadSizeGuardInitialized) return;
    window.__pojokFileUploadSizeGuardInitialized = true;

    const DEFAULT_MAX_MB = 5;
    const SPREADSHEET_MAX_MB = 20;

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatSizeMb(bytes) {
        return (bytes / (1024 * 1024)).toFixed(2).replace('.', ',');
    }

    function getMaxMbForInput(input) {
        if (input && input.dataset && input.dataset.maxMb) {
            const parsed = parseFloat(input.dataset.maxMb);
            if (!isNaN(parsed) && parsed > 0) return parsed;
        }
        if (input) {
            if (input.id === 'import_file_input') return SPREADSHEET_MAX_MB;
            const accept = String(input.getAttribute('accept') || '').toLowerCase();
            if (/\.(xlsx|csv)/.test(accept) && !/(image|pdf|doc)/.test(accept)) {
                return SPREADSHEET_MAX_MB;
            }
        }
        return DEFAULT_MAX_MB;
    }

    function fireUploadSizePopup(htmlMessage, plainMessage) {
        const showSwal = function() {
            if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Melebihi Batas!',
                    html: '<div style="font-size: 14px; line-height: 1.6; color: #334155;">' + htmlMessage + '</div>',
                    confirmButtonColor: '#800000',
                    confirmButtonText: 'Mengerti',
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl border-2 border-red-100 p-6',
                        title: 'text-red-600 font-bold text-xl mb-1',
                        confirmButton: 'rounded-xl font-bold px-8 py-2.5 text-sm shadow-md bg-[#800000] hover:bg-[#600000] text-white'
                    }
                });
                return true;
            }
            return false;
        };

        if (!showSwal()) {
            window.setTimeout(function() {
                if (!showSwal()) {
                    window.alert(plainMessage);
                }
            }, 120);
        }
    }

    function showOversizedFilesAlert(oversizedFiles, maxMb, keptCount) {
        if (!oversizedFiles || !oversizedFiles.length) return;

        if (oversizedFiles.length === 1 && keptCount === 0) {
            const f = oversizedFiles[0];
            const sizeStr = formatSizeMb(f.size);
            const html = 'File <strong>"' + escapeHtml(f.name) + '"</strong> berukuran <strong>' + sizeStr + ' MB</strong> melebihi batas maksimal unggahan (<strong>' + maxMb + ' MB</strong>).<br><span style="display:block;margin-top:6px;font-size:12.5px;color:#64748b;">Silakan kompres atau pilih file lain dengan ukuran maksimal ' + maxMb + ' MB.</span>';
            const plain = 'Ukuran File Melebihi Batas!\n\nFile "' + f.name + '" (' + sizeStr + ' MB) melebihi batas maksimal ' + maxMb + ' MB. Silakan pilih file dengan ukuran maksimal ' + maxMb + ' MB.';
            fireUploadSizePopup(html, plain);
            return;
        }

        const itemsHtml = oversizedFiles.slice(0, 3).map(function(f) {
            return '&bull; <strong>' + escapeHtml(f.name) + '</strong> (' + formatSizeMb(f.size) + ' MB)';
        }).join('<br>');
        const moreCount = oversizedFiles.length > 3 ? ('<br>&bull; dan ' + (oversizedFiles.length - 3) + ' file lainnya') : '';
        const tailNote = keptCount > 0
            ? 'File di atas otomatis tidak disertakan karena melebihi batas <strong>' + maxMb + ' MB</strong>, sedangkan ' + keptCount + ' file lainnya yang sesuai ukuran tetap dipilih.'
            : 'Batas maksimal ukuran per file adalah <strong>' + maxMb + ' MB</strong>. Silakan pilih file dengan ukuran yang sesuai.';

        const html = '<div style="text-align:left;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:10px 12px;margin-bottom:10px;font-size:13px;">' + itemsHtml + moreCount + '</div>' +
            '<span style="font-size:12.5px;color:#475569;display:block;">' + tailNote + '</span>';
        const plain = 'Ukuran File Melebihi Batas (' + maxMb + ' MB):\n' +
            oversizedFiles.map(function(f) { return '- ' + f.name + ' (' + formatSizeMb(f.size) + ' MB)'; }).join('\n');

        fireUploadSizePopup(html, plain);
    }

    // 1. Capture-phase listener pada semua <input type="file">
    document.addEventListener('change', function(e) {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
        if (!input.files || input.files.length === 0) return;

        const maxMb = getMaxMbForInput(input);
        const maxBytes = maxMb * 1024 * 1024;
        const allFiles = Array.from(input.files);
        const oversized = [];
        const valid = [];

        for (let i = 0; i < allFiles.length; i++) {
            if (allFiles[i].size > maxBytes) {
                oversized.push(allFiles[i]);
            } else {
                valid.push(allFiles[i]);
            }
        }

        if (oversized.length === 0) return;

        if (!input.multiple || valid.length === 0) {
            input.value = '';
            if (input.id === 'import_file_input') {
                const errEl = document.getElementById('import_file_error');
                if (errEl) {
                    errEl.textContent = 'Ukuran file (' + formatSizeMb(oversized[0].size) + ' MB) melebihi batas maksimal ' + maxMb + 'MB.';
                    errEl.classList.remove('hidden');
                }
            }
            e.preventDefault();
            e.stopImmediatePropagation();
            showOversizedFilesAlert(oversized, maxMb, 0);
            return;
        }

        if (typeof DataTransfer !== 'undefined') {
            const dt = new DataTransfer();
            valid.forEach(function(file) { dt.items.add(file); });
            input.files = dt.files;
        }
        showOversizedFilesAlert(oversized, maxMb, valid.length);
    }, true);

    // 2. Capture-phase listener pada drag-and-drop berkas
    document.addEventListener('drop', function(e) {
        if (!e.dataTransfer || !e.dataTransfer.files || e.dataTransfer.files.length === 0) return;

        const targetEl = e.target && e.target.nodeType === 1 ? e.target : document.body;
        const container = targetEl.closest ? (targetEl.closest('#dropzone, #dropzone-area, form, div') || document) : document;
        const fileInput = (targetEl.tagName === 'INPUT' && targetEl.type === 'file')
            ? targetEl
            : (container.querySelector ? container.querySelector('input[type="file"]') : null);

        const maxMb = getMaxMbForInput(fileInput);
        const maxBytes = maxMb * 1024 * 1024;
        const droppedFiles = Array.from(e.dataTransfer.files);
        const oversized = droppedFiles.filter(function(f) { return f.size > maxBytes; });
        const valid = droppedFiles.filter(function(f) { return f.size <= maxBytes; });

        if (oversized.length === 0) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        const dz = targetEl.closest ? targetEl.closest('#dropzone, #dropzone-area') : null;
        if (dz) {
            dz.classList.remove('border-[#800000]', 'bg-red-50/50');
        }

        if (fileInput && fileInput.multiple && valid.length > 0 && typeof DataTransfer !== 'undefined') {
            const dt = new DataTransfer();
            valid.forEach(function(file) { dt.items.add(file); });
            fileInput.files = dt.files;
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            showOversizedFilesAlert(oversized, maxMb, valid.length);
        } else {
            showOversizedFilesAlert(oversized, maxMb, 0);
        }
    }, true);

    @if(!empty($oversizedErrors))
    document.addEventListener('DOMContentLoaded', function() {
        const serverMessages = @json($oversizedErrors);
        const htmlList = serverMessages.map(function(m) {
            return '<div>' + escapeHtml(m) + '</div>';
        }).join('');
        fireUploadSizePopup(htmlList, serverMessages.join('\n'));
    });
    @endif
})();
</script>
