//
const imageInput = document.querySelector('#image');
const imageName = document.querySelector('#image-name');
const imagePreview = document.querySelector('#image-preview');

if (imageInput instanceof HTMLInputElement && imageName instanceof HTMLElement && imagePreview instanceof HTMLImageElement) {
    let previewUrl = null;

    imageInput.addEventListener('change', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = imageInput.files?.[0];

        if (!file) {
            imageName.textContent = 'No photo selected';
            imagePreview.removeAttribute('src');
            imagePreview.classList.add('hidden');

            return;
        }

        previewUrl = URL.createObjectURL(file);
        imageName.textContent = file.name;
        imagePreview.src = previewUrl;
        imagePreview.classList.remove('hidden');
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    }, { once: true });
}

document.querySelectorAll('img[data-product-image]').forEach((image) => {
    const fitProductImage = () => {
        if (!image.naturalWidth || !image.naturalHeight) {
            return;
        }

        const isPortrait = image.naturalHeight > image.naturalWidth;

        image.classList.toggle('object-cover', isPortrait);
        image.classList.toggle('object-contain', !isPortrait);
    };

    if (image.complete) {
        fitProductImage();
    } else {
        image.addEventListener('load', fitProductImage, { once: true });
    }
});

document.querySelectorAll('dialog[data-order-confirmation]').forEach((dialog) => {
    if (dialog instanceof HTMLDialogElement) {
        dialog.showModal();
    }
});
