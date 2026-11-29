const productForm = document.getElementById('productForm');
const productTableBody = document.getElementById('productTableBody');
const formMessage = document.getElementById('formMessage');
const totalProducts = document.getElementById('totalProducts');
const totalStock = document.getElementById('totalStock');

function showMessage(message, type) {
    formMessage.innerHTML = '';

    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.setAttribute('role', 'alert');
    alert.textContent = message;

    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'btn-close';
    closeButton.setAttribute('data-bs-dismiss', 'alert');
    closeButton.setAttribute('aria-label', 'Close');

    alert.appendChild(closeButton);
    formMessage.appendChild(alert);
}

function addProductToTable(product) {
    const emptyRow = productTableBody.querySelector('td[colspan="6"]');

    if (emptyRow) {
        productTableBody.innerHTML = '';
    }

    const row = document.createElement('tr');

    const values = [
        product.product_id,
        product.product_name,
        product.category_name,
        Number(product.price).toLocaleString('en-US'),
        Number(product.stock_quantity).toLocaleString('en-US'),
        'Just now'
    ];

    values.forEach(value => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
    });

    productTableBody.prepend(row);
}

productForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const submitButton = productForm.querySelector('button[type="submit"]');
    const formData = new FormData(productForm);

    const categorySelect = document.getElementById('category_id');
    const selectedCategory = categorySelect.options[categorySelect.selectedIndex];

    const categoryName = selectedCategory.textContent.trim();
    const stockQuantity = Number(formData.get('stock_quantity'));

    submitButton.disabled = true;
    submitButton.textContent = 'Saving...';

    try {
        const response = await fetch('../api/save_product.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to save product.');
        }

        const product = {
            ...result.data,
            category_name: categoryName
        };

        addProductToTable(product);

        const currentTotalProducts = Number(totalProducts.textContent);
        const currentTotalStock = Number(totalStock.textContent.replace(/,/g, ''));

        totalProducts.textContent = currentTotalProducts + 1;
        totalStock.textContent = (currentTotalStock + stockQuantity).toLocaleString('en-US');

        showMessage(result.message, 'success');

        productForm.reset();
    } catch (error) {
        showMessage(error.message || 'A network error occurred.', 'danger');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Add Product';
    }
});
