window.CheckBefore = window.CheckBefore || {};

CheckBefore.compressImage = function (file, maxSize = 1600, quality = 0.8) {
    return new Promise((resolve) => {
        if (!file || !file.type || !file.type.startsWith('image/') || file.type === 'image/gif') {
            resolve(file);
            return;
        }

        const reader = new FileReader();
        reader.onerror = () => resolve(file);
        reader.onload = (event) => {
            const img = new Image();
            img.onerror = () => resolve(file);
            img.onload = () => {
                let { width, height } = img;
                if (!width || !height) {
                    resolve(file);
                    return;
                }

                const ratio = Math.min(1, maxSize / Math.max(width, height));
                width = Math.round(width * ratio);
                height = Math.round(height * ratio);

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    resolve(file);
                    return;
                }
                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob((blob) => {
                    if (!blob || blob.size >= file.size) {
                        resolve(file);
                        return;
                    }
                    const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                    resolve(new File([blob], name, { type: 'image/jpeg' }));
                }, 'image/jpeg', quality);
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });
};

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-lightbox]');
    if (!trigger) {
        return;
    }
    event.preventDefault();

    const src = trigger.dataset.lightbox || trigger.getAttribute('href') || trigger.getAttribute('src');
    const box = document.getElementById('cb-lightbox');
    if (!box || !src) {
        return;
    }
    box.querySelector('img').src = src;
    box.classList.add('show');
});

document.addEventListener('click', (event) => {
    const box = document.getElementById('cb-lightbox');
    if (box && box.classList.contains('show') && (event.target === box || event.target.closest('.btn-close'))) {
        box.classList.remove('show');
        box.querySelector('img').src = '';
    }
});

document.addEventListener('keydown', (event) => {
    const box = document.getElementById('cb-lightbox');
    if (event.key === 'Escape' && box) {
        box.classList.remove('show');
    }
});

document.addEventListener('alpine:init', () => {
    Alpine.data('photoUpload', (property, maxSize = 1600) => ({
        uploading: false,
        progress: 0,
        error: null,

        async pick(event) {
            const input = event.target;
            const file = input?.files?.[0];
            if (!file) {
                return;
            }

            if (!file.type || !file.type.startsWith('image/')) {
                this.error = 'กรุณาเลือกไฟล์รูปภาพเท่านั้น (JPG, PNG, WebP)';
                input.value = '';
                return;
            }

            this.error = null;
            this.uploading = true;
            this.progress = 0;

            const compressed = await CheckBefore.compressImage(file, maxSize);

            this.$wire.upload(
                property,
                compressed,
                () => { this.uploading = false; input.value = ''; },
                () => { this.uploading = false; this.error = 'อัปโหลดรูปไม่สำเร็จ กรุณาลองใหม่'; input.value = ''; },
                (e) => { this.progress = e.detail.progress; }
            );
        },
    }));
});

window.addEventListener('scroll-to-missing', () => {
    requestAnimationFrame(() => {
        const el = document.querySelector('.inspect-item.missing, .is-invalid');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});

document.addEventListener('show.bs.modal', (event) => {
    if (event.target?.id !== 'logoutConfirmModal') {
        return;
    }
    const sidebar = document.getElementById('cbSidebar');
    if (sidebar && sidebar.classList.contains('show') && window.bootstrap?.Offcanvas) {
        window.bootstrap.Offcanvas.getOrCreateInstance(sidebar).hide();
    }
});

window.addEventListener('school-brand-updated', (event) => {
    const { name, logoUrl } = event.detail || {};

    if (typeof name === 'string') {
        document.querySelectorAll('[data-brand-name]').forEach((el) => {
            el.textContent = name;
        });
    }

    document.querySelectorAll('[data-brand-logo-slot]').forEach((slot) => {
        const isMobile = slot.dataset.brandLogoSlot === 'mobile';
        slot.replaceChildren();

        if (logoUrl) {
            const img = document.createElement('img');
            img.src = logoUrl;
            img.alt = name || 'โลโก้โรงเรียน';
            img.className = isMobile ? 'cb-brand-logo cb-brand-logo-sm' : 'cb-brand-logo';
            slot.appendChild(img);
        } else {
            const span = document.createElement('span');
            span.className = 'cb-brand-icon';
            if (isMobile) {
                span.style.width = '30px';
                span.style.height = '30px';
                span.style.borderRadius = '8px';
                span.style.fontSize = '.9rem';
            }
            const icon = document.createElement('i');
            icon.className = isMobile ? 'bi bi-car-front-fill' : 'bi bi-car-front-fill fs-5';
            span.appendChild(icon);
            slot.appendChild(span);
        }
    });
});
