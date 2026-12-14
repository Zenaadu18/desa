import './bootstrap';

// Native <dialog> preview handler & global civic interactions
document.addEventListener('DOMContentLoaded', () => {
    const previewDialog = document.getElementById('civic-preview-dialog');
    if (previewDialog) {
        const titleEl = previewDialog.querySelector('[data-preview-title]');
        const imgEl = previewDialog.querySelector('[data-preview-image]');
        const frameEl = previewDialog.querySelector('[data-preview-frame]');
        const downloadEl = previewDialog.querySelector('[data-preview-download]');

        window.addEventListener('open-preview-modal', (event) => {
            const { title = 'Pratinjau Dokumen', url = '' } = event.detail || {};
            if (!url) return;

            const ext = url.split('?')[0].split('.').pop().toLowerCase();
            const isImage = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'].includes(ext);

            if (titleEl) titleEl.textContent = title;
            if (downloadEl) downloadEl.setAttribute('href', url);

            if (isImage) {
                imgEl.src = url;
                imgEl.classList.remove('hidden');
                frameEl.src = 'about:blank';
                frameEl.classList.add('hidden');
            } else {
                frameEl.src = url;
                frameEl.classList.remove('hidden');
                imgEl.src = '';
                imgEl.classList.add('hidden');
            }

            if (typeof previewDialog.showModal === 'function') {
                previewDialog.showModal();
            }
        });

        previewDialog.querySelectorAll('[data-preview-close]').forEach((btn) => {
            btn.addEventListener('click', () => previewDialog.close());
        });

        // Light-dismiss when clicking backdrop
        previewDialog.addEventListener('click', (e) => {
            if (e.target === previewDialog) {
                previewDialog.close();
            }
        });

        previewDialog.addEventListener('close', () => {
            if (imgEl) imgEl.src = '';
            if (frameEl) frameEl.src = 'about:blank';
        });
    }
});
