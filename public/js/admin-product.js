document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                imageInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    }

    // Efek loading pada tombol submit
    const productForm = document.getElementById('productForm');
    const submitButton = document.getElementById('submitButton');

    if (productForm && submitButton) {
        productForm.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.textContent = 'Menyimpan...';
        });
    }
});
