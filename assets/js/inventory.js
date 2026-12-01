const productForm = document.getElementById('productForm');
const productTableBody = document.getElementById('productTableBody');
const formMessage = document.getElementById('formMessage');
const totalProducts = document.getElementById('totalProducts');
const totalStock = document.getElementById('totalStock');
const productIdInput = document.getElementById('product_id');
const formTitle = document.getElementById('formTitle');
const submitButton = document.getElementById('submitButton');

function showMessage(message, type, container = formMessage) {
    container.innerHTML = '';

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
    container.appendChild(alert);
}

function formatNumber(value) {
    return Number(value).toLocaleString('en-US');
}

function createCell(value) {
    const cell = document.createElement('td');
    cell.textContent = value;
    return cell;
}

function createEditButton(product) {
    const button = document.createElement('button');

    button.type = 'button';
    button.className = 'btn btn-sm btn-outline-primary edit-button';
    button.textContent = 'Edit';

    button.dataset.productId = product.product_id;
    button.dataset.productName = product.product_name;
    button.dataset.categoryId = product.category_id;
    button.dataset.price = product.price;
    button.dataset.stockQuantity = product.stock_quantity;

    return button;
}

function createProductRow(product) {
    const row = document.createElement('tr');

    row.appendChild(createCell(product.product_id));
    row.appendChild(createCell(product.product_name));
    row.appendChild(createCell(product.category_name));
    row.appendChild(createCell(formatNumber(product.price)));
    row.appendChild(createCell(formatNumber(product.stock_quantity)));
    row.appendChild(createCell(product.updated_at));

    const actionCell = document.createElement('td');
    actionCell.appendChild(createEditButton(product));
    row.appendChild(actionCell);

    return row;
}

function addProductToTable(product) {
    const emptyRow = productTableBody.querySelector('td[colspan]');

    if (emptyRow) {
        productTableBody.innerHTML = '';
    }

    productTableBody.prepend(createProductRow(product));
}

function updateProductInTable(product) {
    const rows = productTableBody.querySelectorAll('tr');

    rows.forEach(row => {
        const idCell = row.cells[0];

        if (idCell && idCell.textContent.trim() === String(product.product_id)) {
            row.replaceWith(createProductRow(product));
        }
    });
}

function resetProductForm() {
    productForm.reset();
    productIdInput.value = '';
    formTitle.textContent = 'Add New Product';
    submitButton.textContent = 'Add Product';
}

productTableBody.addEventListener('click', function (event) {
    const editButton = event.target.closest('.edit-button');

    if (!editButton) {
        return;
    }

    productIdInput.value = editButton.dataset.productId;
    document.getElementById('product_name').value = editButton.dataset.productName;
    document.getElementById('category_id').value = editButton.dataset.categoryId;
    document.getElementById('price').value = editButton.dataset.price;
    document.getElementById('stock_quantity').value = editButton.dataset.stockQuantity;

    formTitle.textContent = 'Edit Product';
    submitButton.textContent = 'Update Product';

    formMessage.innerHTML = '';

    productForm.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
});

productForm.addEventListener('reset', function () {
    productIdInput.value = '';
    formTitle.textContent = 'Add New Product';
    submitButton.textContent = 'Add Product';
});

productForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const formData = new FormData(productForm);
    const isEditing = productIdInput.value !== '';

    const previousStock = isEditing
        ? Number(productTableBody.querySelector(
            `button[data-product-id="${productIdInput.value}"]`
        )?.dataset.stockQuantity || 0)
        : 0;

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

        const product = result.data;

        if (isEditing) {
            updateProductInTable(product);

            const currentTotalStock = Number(
                totalStock.textContent.replace(/,/g, '')
            );

            const stockDifference =
                Number(product.stock_quantity) - previousStock;

            totalStock.textContent = formatNumber(
                currentTotalStock + stockDifference
            );
        } else {
            addProductToTable(product);

            const currentTotalProducts = Number(totalProducts.textContent);
            const currentTotalStock = Number(
                totalStock.textContent.replace(/,/g, '')
            );

            totalProducts.textContent = currentTotalProducts + 1;
            totalStock.textContent = formatNumber(
                currentTotalStock + Number(product.stock_quantity)
            );
        }

        showMessage(result.message, 'success');
        resetProductForm();
    } catch (error) {
        showMessage(error.message || 'A network error occurred.', 'danger');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = productIdInput.value
            ? 'Update Product'
            : 'Add Product';
    }
});

// ----- Add category -----
const categoryForm = document.getElementById('categoryForm');
const categoryMessage = document.getElementById('categoryMessage');
const categoryButton = document.getElementById('categoryButton');
const categorySelect = document.getElementById('category_id');
const totalCategories = document.getElementById('totalCategories');

categoryForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    categoryButton.disabled = true;

    try {
        const response = await fetch('../api/categories.php', {
            method: 'POST',
            body: new FormData(categoryForm)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to add category.');
        }

        // Add the new category to the product form without reloading the page
        const category = result.data;
        categorySelect.add(new Option(category.category_name, category.category_id));

        // The first option is "Select a category", so do not count it
        totalCategories.textContent = categorySelect.options.length - 1;

        categoryForm.reset();
        showMessage(result.message, 'success', categoryMessage);
    } catch (error) {
        showMessage(error.message || 'A network error occurred.', 'danger', categoryMessage);
    } finally {
        categoryButton.disabled = false;
    }
});
