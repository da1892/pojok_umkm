<!-- WhatsApp-style In-Page Image Lightbox Viewer -->
<div id="waLightboxModal" role="dialog" aria-modal="true" aria-labelledby="waLightboxCaption"
     class="hidden fixed inset-0 z-[9999] flex-col bg-black/95 backdrop-blur-xs select-none transition-opacity duration-200 opacity-0">
    <!-- Top Toolbar -->
    <div class="px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 bg-gradient-to-b from-black/80 to-transparent text-white shrink-0 z-10">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="min-w-0">
                <h4 id="waLightboxCaption" class="text-sm font-bold leading-tight truncate">Foto Lampiran</h4>
                <p id="waLightboxFilename" class="text-[11px] text-white/65 font-mono truncate"></p>
            </div>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- Zoom Controls -->
            <div class="hidden sm:flex items-center bg-white/10 border border-white/15 rounded-xl p-0.5">
                <button type="button" onclick="waLightboxZoom(-0.25)" class="p-1.5 hover:bg-white/15 rounded-lg transition-colors cursor-pointer" title="Perkecil">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"/></svg>
                </button>
                <button type="button" id="waLightboxZoomLabel" onclick="waLightboxResetZoom()" class="px-2 text-[11px] font-bold font-mono hover:text-emerald-300 transition-colors cursor-pointer" title="Reset Zoom (100%)">
                    100%
                </button>
                <button type="button" onclick="waLightboxZoom(0.25)" class="p-1.5 hover:bg-white/15 rounded-lg transition-colors cursor-pointer" title="Perbesar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                </button>
            </div>

            <!-- Download Button -->
            <button type="button" onclick="waLightboxDownload()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-bold transition-colors cursor-pointer" title="Unduh Foto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span class="hidden sm:inline">Unduh</span>
            </button>

            <!-- Close Button -->
            <button type="button" onclick="closeWaImageViewer()" class="p-2 rounded-xl bg-white/10 hover:bg-red-600/80 border border-white/15 text-white transition-colors cursor-pointer" title="Tutup (Esc)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <!-- Center Image Stage -->
    <div id="waLightboxStage" onclick="if(event.target === this) closeWaImageViewer()" class="flex-1 relative flex items-center justify-center overflow-auto p-3 sm:p-8">
        <!-- Prev Button -->
        <button type="button" id="waLightboxPrev" onclick="waLightboxStep(-1); event.stopPropagation();" class="hidden absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 p-2.5 sm:p-3 rounded-full bg-black/55 hover:bg-black/80 text-white border border-white/20 shadow-lg transition-all cursor-pointer" title="Foto Sebelumnya">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </button>

        <img id="waLightboxImg" src="" alt="Preview Foto Lampiran" onclick="waLightboxToggleZoom(event)"
             class="max-w-full max-h-[82vh] object-contain rounded-lg shadow-2xl transition-transform duration-200 cursor-zoom-in">

        <!-- Next Button -->
        <button type="button" id="waLightboxNext" onclick="waLightboxStep(1); event.stopPropagation();" class="hidden absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 p-2.5 sm:p-3 rounded-full bg-black/55 hover:bg-black/80 text-white border border-white/20 shadow-lg transition-all cursor-pointer" title="Foto Berikutnya">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    <!-- Bottom Hint Strip -->
    <div class="px-4 py-2.5 text-center text-[11px] text-white/55 shrink-0 flex items-center justify-center gap-3">
        <span id="waLightboxCounter" class="hidden font-bold text-white/80 bg-white/10 px-2.5 py-0.5 rounded-full"></span>
        <span>Klik gambar untuk zoom &bull; Klik area gelap atau tekan Esc untuk menutup</span>
    </div>
</div>

<script>
(function() {
    let waGallery = [];
    let waCurrentIndex = 0;
    let waZoomLevel = 1;

    function getModal() {
        const modal = document.getElementById('waLightboxModal');
        if (modal && modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        return modal;
    }

    function applyZoomUI() {
        const img = document.getElementById('waLightboxImg');
        const label = document.getElementById('waLightboxZoomLabel');
        if (!img) return;
        img.style.transform = `scale(${waZoomLevel})`;
        img.classList.toggle('cursor-zoom-in', waZoomLevel <= 1);
        img.classList.toggle('cursor-zoom-out', waZoomLevel > 1);
        if (label) {
            label.textContent = Math.round(waZoomLevel * 100) + '%';
        }
    }

    function renderCurrentImage() {
        const item = waGallery[waCurrentIndex];
        if (!item) return;

        const img = document.getElementById('waLightboxImg');
        const captionEl = document.getElementById('waLightboxCaption');
        const filenameEl = document.getElementById('waLightboxFilename');
        const prevBtn = document.getElementById('waLightboxPrev');
        const nextBtn = document.getElementById('waLightboxNext');
        const counterEl = document.getElementById('waLightboxCounter');

        waZoomLevel = 1;
        applyZoomUI();

        if (img) img.src = item.src;
        if (captionEl) captionEl.textContent = item.caption || 'Foto Lampiran';
        if (filenameEl) filenameEl.textContent = item.name || '';

        const hasMultiple = waGallery.length > 1;
        if (prevBtn) prevBtn.classList.toggle('hidden', !hasMultiple);
        if (nextBtn) nextBtn.classList.toggle('hidden', !hasMultiple);
        if (counterEl) {
            counterEl.classList.toggle('hidden', !hasMultiple);
            if (hasMultiple) {
                counterEl.textContent = (waCurrentIndex + 1) + ' / ' + waGallery.length;
            }
        }
    }

    window.openWaImageViewer = function(triggerEl) {
        const modal = getModal();
        if (!modal || !triggerEl) return;

        const src = triggerEl.getAttribute('data-wa-src') || '';
        if (!src || src === '#') return;

        const group = triggerEl.closest('.wa-gallery-group');
        const items = [];
        const seenKeys = new Set();

        if (group) {
            group.querySelectorAll('[data-wa-src]').forEach(function(el) {
                const elSrc = el.getAttribute('data-wa-src');
                const elKey = el.getAttribute('data-wa-key') || elSrc;
                if (elSrc && !seenKeys.has(elKey)) {
                    seenKeys.add(elKey);
                    items.push({
                        key: elKey,
                        src: elSrc,
                        name: el.getAttribute('data-wa-name') || 'lampiran-foto',
                        caption: el.getAttribute('data-wa-caption') || 'Foto Lampiran'
                    });
                }
            });
        }

        if (items.length === 0) {
            items.push({
                key: src,
                src: src,
                name: triggerEl.getAttribute('data-wa-name') || 'lampiran-foto',
                caption: triggerEl.getAttribute('data-wa-caption') || 'Foto Lampiran'
            });
        }

        const targetKey = triggerEl.getAttribute('data-wa-key') || src;
        waGallery = items;
        waCurrentIndex = Math.max(0, items.findIndex(function(it) { return it.key === targetKey; }));

        renderCurrentImage();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(function() {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
        });
    };

    window.closeWaImageViewer = function() {
        const modal = document.getElementById('waLightboxModal');
        if (!modal || modal.classList.contains('hidden')) return;

        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(function() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            const img = document.getElementById('waLightboxImg');
            if (img) img.src = '';
            waZoomLevel = 1;
            applyZoomUI();
        }, 180);
    };

    window.waLightboxStep = function(delta) {
        if (waGallery.length <= 1) return;
        waCurrentIndex = (waCurrentIndex + delta + waGallery.length) % waGallery.length;
        renderCurrentImage();
    };

    window.waLightboxZoom = function(delta) {
        waZoomLevel = Math.min(3, Math.max(0.5, waZoomLevel + delta));
        applyZoomUI();
    };

    window.waLightboxResetZoom = function() {
        waZoomLevel = 1;
        applyZoomUI();
    };

    window.waLightboxToggleZoom = function(e) {
        if (e) e.stopPropagation();
        waZoomLevel = waZoomLevel > 1 ? 1 : 1.75;
        applyZoomUI();
    };

    window.triggerSafeDownload = function(src, filename) {
        if (!src || src === '#') return;
        try {
            if (src.startsWith('data:')) {
                const parts = src.split(',');
                const mimeMatch = parts[0].match(/:(.*?);/);
                const mime = mimeMatch ? mimeMatch[1] : 'application/octet-stream';
                const binary = atob(parts[1]);
                const array = new Uint8Array(binary.length);
                for (let i = 0; i < binary.length; i++) {
                    array[i] = binary.charCodeAt(i);
                }
                const blob = new Blob([array], { type: mime });
                const blobUrl = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = blobUrl;
                a.download = filename || 'lampiran';
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(function() { URL.revokeObjectURL(blobUrl); }, 2000);
                return;
            }
            const a = document.createElement('a');
            a.href = src;
            a.download = filename || 'lampiran';
            document.body.appendChild(a);
            a.click();
            a.remove();
        } catch (err) {
            window.open(src, '_blank');
        }
    };

    window.waLightboxDownload = function() {
        const item = waGallery[waCurrentIndex];
        if (!item) return;
        window.triggerSafeDownload(item.src, item.name);
    };

    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('waLightboxModal');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
            window.closeWaImageViewer();
        } else if (e.key === 'ArrowLeft') {
            window.waLightboxStep(-1);
        } else if (e.key === 'ArrowRight') {
            window.waLightboxStep(1);
        } else if (e.key === '+' || e.key === '=') {
            window.waLightboxZoom(0.25);
        } else if (e.key === '-') {
            window.waLightboxZoom(-0.25);
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const stage = document.getElementById('waLightboxStage');
        if (stage) {
            stage.addEventListener('wheel', function(e) {
                const modal = document.getElementById('waLightboxModal');
                if (!modal || modal.classList.contains('hidden')) return;
                e.preventDefault();
                window.waLightboxZoom(e.deltaY < 0 ? 0.15 : -0.15);
            }, { passive: false });
        }
    });
})();
</script>
