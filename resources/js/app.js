document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Interactive Hero AR Evidence Switcher (Gudang, Denah, Gembok, Chat)
    const evidenceTabs = document.querySelectorAll('[data-evidence-tab]');
    const heroPreviewImg = document.getElementById('hero-evidence-img');
    const heroPreviewTag = document.getElementById('hero-evidence-tag');
    const heroPreviewTitle = document.getElementById('hero-evidence-title');
    const heroPreviewDesc = document.getElementById('hero-evidence-desc');

    if (evidenceTabs.length && heroPreviewImg && heroPreviewTag && heroPreviewTitle && heroPreviewDesc) {
        evidenceTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                evidenceTabs.forEach((btn) => {
                    btn.classList.remove('ring-2', 'ring-[#d4af63]', 'bg-[#7a1624]', 'text-[#f6ead0]', 'shadow-lg');
                    btn.classList.add('bg-[#1b171f]', 'text-[#e8d9b8]');
                });
                tab.classList.remove('bg-[#1b171f]', 'text-[#e8d9b8]');
                tab.classList.add('ring-2', 'ring-[#d4af63]', 'bg-[#7a1624]', 'text-[#f6ead0]', 'shadow-lg');

                heroPreviewImg.src = tab.dataset.evidenceImg || '';
                heroPreviewImg.alt = tab.dataset.evidenceTitle || 'Pratinjau Bukti AR';
                heroPreviewTag.textContent = tab.dataset.evidenceTag || '';
                heroPreviewTitle.textContent = tab.dataset.evidenceTitle || '';
                heroPreviewDesc.textContent = tab.dataset.evidenceDesc || '';
            });
        });
    }

    // Interactive Padlock Toggle (gembok.png <-> gembokbuka.png) + audio cue
    const padlockBtn = document.getElementById('padlock-toggle-btn');
    const padlockImg = document.getElementById('padlock-img');
    const padlockStatus = document.getElementById('padlock-status');
    const padlockAudio = document.getElementById('padlock-sfx');

    if (padlockBtn && padlockImg && padlockStatus) {
        padlockBtn.addEventListener('click', () => {
            const isLocked = padlockBtn.getAttribute('data-locked') === 'true';
            const nextLocked = !isLocked;

            padlockBtn.setAttribute('data-locked', nextLocked ? 'true' : 'false');
            padlockImg.src = nextLocked
                ? padlockBtn.dataset.lockedSrc
                : padlockBtn.dataset.unlockedSrc;
            padlockStatus.textContent = nextLocked ? 'TERKUNCI — Klik untuk Membuka Bukti' : 'TERBUKA — Akses Gudang Olahraga Terungkap';
            padlockBtn.textContent = nextLocked ? 'Buka Gembok Bukti' : 'Kunci Kembali';

            if (!nextLocked && padlockAudio) {
                padlockAudio.currentTime = 0;
                padlockAudio.play().catch(() => {});
            }
        });
    }

    // Character Full Profile Card Modal (Card_Besar_*.jpeg)
    const charButtons = document.querySelectorAll('[data-char-card-large]');
    const charModal = document.getElementById('character-card-modal');
    const charModalImg = document.getElementById('character-modal-img');
    const charModalClose = document.getElementById('character-modal-close');

    if (charModal && charModalImg) {
        charButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                charModalImg.src = btn.getAttribute('data-char-card-large');
                charModalImg.alt = btn.getAttribute('data-char-name') || 'Profil Karakter';
                charModal.classList.remove('hidden');
                charModal.classList.add('flex');
            });
        });

        const closeCharModal = () => {
            charModal.classList.add('hidden');
            charModal.classList.remove('flex');
        };

        if (charModalClose) charModalClose.addEventListener('click', closeCharModal);
        charModal.addEventListener('click', (e) => {
            if (e.target === charModal) closeCharModal();
        });
    }

    // Image Zoom Modal (Denah CCTV & TKP)
    const zoomTriggers = document.querySelectorAll('[data-zoom-img]');
    const zoomModal = document.getElementById('image-zoom-modal');
    const zoomImg = document.getElementById('image-zoom-target');
    const zoomCaption = document.getElementById('image-zoom-caption');
    const zoomClose = document.getElementById('image-zoom-close');

    if (zoomModal && zoomImg) {
        zoomTriggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                zoomImg.src = trigger.getAttribute('data-zoom-img');
                if (zoomCaption) {
                    zoomCaption.textContent = trigger.getAttribute('data-zoom-caption') || '';
                }
                zoomModal.classList.remove('hidden');
                zoomModal.classList.add('flex');
            });
        });

        const closeZoom = () => {
            zoomModal.classList.add('hidden');
            zoomModal.classList.remove('flex');
        };

        if (zoomClose) zoomClose.addEventListener('click', closeZoom);
        zoomModal.addEventListener('click', (e) => {
            if (e.target === zoomModal) closeZoom();
        });
    }

    // FAQ Accordion
    const faqButtons = document.querySelectorAll('[data-faq-toggle]');
    faqButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-faq-toggle');
            const answer = document.getElementById(targetId);
            const icon = button.querySelector('[data-faq-icon]');
            if (!answer) return;

            const isHidden = answer.classList.contains('hidden');
            answer.classList.toggle('hidden');
            if (icon) {
                icon.textContent = isHidden ? '−' : '+';
            }
        });
    });

    // Live Barcode API Demo Test
    const scanButtons = document.querySelectorAll('[data-scan-code]');
    const scanModal = document.getElementById('scan-result-modal');
    const scanResultBody = document.getElementById('scan-result-body');
    const scanCloseBtn = document.getElementById('scan-result-close');

    if (scanModal && scanResultBody) {
        scanButtons.forEach((btn) => {
            btn.addEventListener('click', async () => {
                const code = btn.getAttribute('data-scan-code');
                scanModal.classList.remove('hidden');
                scanModal.classList.add('flex');
                scanResultBody.innerHTML = '<p class="text-sm text-[#c7b89c]">Memanggil REST API /api/barcodes/scan/' + code + ' ...</p>';

                try {
                    const response = await fetch('/api/barcodes/scan/' + encodeURIComponent(code));
                    const payload = await response.json();

                    if (!response.ok || payload.status !== 'success') {
                        scanResultBody.innerHTML = '<p class="text-sm text-rose-400 font-medium">' + (payload.message || 'Gagal membaca barcode.') + '</p>';
                        return;
                    }

                    const item = payload.data;
                    scanResultBody.innerHTML = `
                        <div class="space-y-3">
                            <div class="inline-flex items-center gap-2 rounded-full bg-[#4a0e17] border border-[#c9a96e]/40 px-3 py-1 text-xs font-semibold text-[#f3e3bf]">
                                <span>REST API 200 OK</span>
                                <span>•</span>
                                <span>${item.code}</span>
                            </div>
                            <h4 class="text-lg font-bold text-[#f6ead0]">${item.label}</h4>
                            <p class="text-sm text-[#cbbda4]">${item.description ?? ''}</p>
                            <div class="rounded-xl bg-[#110f14] p-3 text-xs text-[#dfd2b7] space-y-1 border border-[#a88b52]/30">
                                <div><span class="font-semibold text-[#c9a96e]">Adegan:</span> Bab ${item.scene?.chapter_number ?? '-'} — ${item.scene?.title ?? '-'}</div>
                                <div><span class="font-semibold text-[#c9a96e]">Tipe AR:</span> ${item.animation_type}</div>
                                <div><span class="font-semibold text-[#c9a96e]">File Aset 3D:</span> <code class="text-amber-300">${item.ar_asset_name}</code></div>
                            </div>
                        </div>
                    `;
                } catch (err) {
                    scanResultBody.innerHTML = '<p class="text-sm text-rose-400">Terjadi kesalahan koneksi ke REST API.</p>';
                }
            });
        });

        if (scanCloseBtn) {
            scanCloseBtn.addEventListener('click', () => {
                scanModal.classList.add('hidden');
                scanModal.classList.remove('flex');
            });
        }

        scanModal.addEventListener('click', (e) => {
            if (e.target === scanModal) {
                scanModal.classList.add('hidden');
                scanModal.classList.remove('flex');
            }
        });
    }

    // Interactive Star Rating Picker in Review Form
    const ratingStars = document.querySelectorAll('[data-rating-value]');
    const ratingInput = document.getElementById('review-rating-input');
    if (ratingStars.length && ratingInput) {
        const paintStars = (value) => {
            ratingStars.forEach((star) => {
                const starVal = Number(star.getAttribute('data-rating-value'));
                if (starVal <= value) {
                    star.classList.add('text-amber-400');
                    star.classList.remove('text-[#4f4338]');
                } else {
                    star.classList.remove('text-amber-400');
                    star.classList.add('text-[#4f4338]');
                }
            });
        };

        paintStars(Number(ratingInput.value || 5));

        ratingStars.forEach((star) => {
            star.addEventListener('click', () => {
                const value = Number(star.getAttribute('data-rating-value'));
                ratingInput.value = String(value);
                paintStars(value);
            });
        });
    }

    // Floating Back to Top Button
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 420) {
                backToTopBtn.classList.remove('hidden');
                backToTopBtn.classList.add('flex');
            } else {
                backToTopBtn.classList.add('hidden');
                backToTopBtn.classList.remove('flex');
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 3D Character Model Viewer Switcher
    const modelTabs = document.querySelectorAll('[data-model-tab]');
    const modelViewer = document.getElementById('character-3d-viewer');
    const modelName = document.getElementById('model-3d-name');
    const modelRole = document.getElementById('model-3d-role');
    const modelDesc = document.getElementById('model-3d-desc');

    if (modelTabs.length && modelViewer && modelName && modelRole && modelDesc) {
        modelTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                modelTabs.forEach((btn) => {
                    btn.classList.remove('bg-[#7a1624]', 'text-[#f6ead0]', 'ring-2', 'ring-[#d4af63]', 'shadow-lg');
                    btn.classList.add('bg-[#1b171f]', 'text-[#e8d9b8]');
                });
                tab.classList.remove('bg-[#1b171f]', 'text-[#e8d9b8]');
                tab.classList.add('bg-[#7a1624]', 'text-[#f6ead0]', 'ring-2', 'ring-[#d4af63]', 'shadow-lg');

                modelViewer.setAttribute('poster', tab.dataset.modelPoster || '');
                modelViewer.setAttribute('src', tab.dataset.modelSrc || '');
                modelViewer.setAttribute('alt', `Model 3D ${tab.dataset.modelName || ''}`);
                modelName.textContent = tab.dataset.modelName || '';
                modelRole.textContent = tab.dataset.modelRole || '';
                modelDesc.textContent = tab.dataset.modelDesc || '';
            });
        });
    }
});
