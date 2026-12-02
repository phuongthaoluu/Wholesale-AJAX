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

function getStockClass(quantity) {
    if (quantity === 0) {
        return 'text-bg-danger';
    }

    return quantity <= 30 ? 'text-bg-warning' : 'text-bg-success';
}

function createStockCell(quantity) {
    const cell = document.createElement('td');
    const badge = document.createElement('span');

    badge.className = `badge ${getStockClass(Number(quantity))}`;
    badge.textContent = formatNumber(quantity);
    cell.appendChild(badge);

    return cell;
}

const inventoryImages = JSON.parse(productTableBody.dataset.images || "{}");
function createProductNameCell(productName) {
    const name = productName.trim().toLowerCase().replace(/\s*-\s*lo\s+\d+$/, "");
    const fileName = Object.prototype.hasOwnProperty.call(inventoryImages, name) ? inventoryImages[name] : "default.jpg";
    const cell = document.createElement("td");
    cell.className = "inventory-product-name";
    const image = document.createElement("img");
    image.className = "inventory-thumb";
    image.src = "../assets/images/products/" + fileName;
    image.alt = "";
    image.loading = "lazy";
    cell.appendChild(image);
    cell.appendChild(document.createTextNode(productName));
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
    row.dataset.productId = product.product_id;

    row.appendChild(createCell(product.product_id));
    row.appendChild(createProductNameCell(product.product_name));
    row.appendChild(createCell(product.category_name));
    row.appendChild(createCell(formatNumber(product.price)));
    row.appendChild(createStockCell(product.stock_quantity));
    row.appendChild(createCell(product.updated_at));

    const actionCell = document.createElement('td');
    actionCell.appendChild(createEditButton(product));
    row.appendChild(actionCell);

    return row;
}

// Add a new row, or replace the old row of the same product.
// Used after saving the form and also by long_polling.js.
function applyProduct(product) {
    const emptyCell = productTableBody.querySelector('td[colspan]');

    if (emptyCell) {
        productTableBody.innerHTML = '';
    }

    const newRow = createProductRow(product);
    newRow.classList.add('row-highlight');

    const oldRow = productTableBody.querySelector(
        `tr[data-product-id="${product.product_id}"]`
    );

    if (oldRow) {
        oldRow.replaceWith(newRow);
    } else {
        productTableBody.prepend(newRow);
    }

    return newRow;
}

// Count again from the table, so the same change is never added twice
function updateSummary() {
    const buttons = productTableBody.querySelectorAll('.edit-button');
    let stockSum = 0;

    buttons.forEach(button => {
        stockSum += Number(button.dataset.stockQuantity);
    });

    totalProducts.textContent = formatNumber(buttons.length);
    totalStock.textContent = formatNumber(stockSum);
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

        applyProduct(result.data);
        updateSummary();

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
