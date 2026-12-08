
document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.form-delete');

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm(
                'Yakin ingin menghapus produk dari keranjang?'
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const products = document.querySelectorAll('.product-item');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {

            const selectedCategory = this.dataset.category;

            categoryButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            products.forEach(product => {
                const productCategory = product.dataset.category;

                if (
                    selectedCategory === 'all' ||
                    productCategory === selectedCategory
                ) {
                    product.style.display = '';
                } else {
                    product.style.display = 'none';
                }
            });

        });
    });
});

document.addEventListener('DOMContentLoaded', function () {

    const categoryButtons = document.querySelectorAll('.category-btn');
    const products = document.querySelectorAll('.product-item');
    const searchInput = document.getElementById('searchProduct');

    let selectedCategory = 'all';

    function filterProducts() {
        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        products.forEach(product => {

            const productCategory = product.dataset.category;

            const productName = product.querySelector('.product-name')
                .textContent.toLowerCase();

            const productDescription = product.querySelector('.text-muted')
                ?.textContent.toLowerCase() || '';

            const matchesCategory =
                selectedCategory === 'all' ||
                productCategory === selectedCategory;

            const matchesSearch =
                productName.includes(keyword) ||
                productDescription.includes(keyword);

            product.style.display =
                matchesCategory && matchesSearch ? '' : 'none';

        });
    }

    // FILTER KATEGORI
    categoryButtons.forEach(button => {

        button.addEventListener('click', function () {

            selectedCategory = this.dataset.category;

            categoryButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            filterProducts();

        });

    });

    // SEARCH PRODUK
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

});