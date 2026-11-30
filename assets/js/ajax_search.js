
const searchInput = document.getElementById("searchInput");
const ajaxSearchBtn = document.getElementById("ajaxSearchBtn");
const productTableBody = document.getElementById("productTableBody");
ajaxSearchBtn.addEventListener("click", searchProducts);

async function searchProducts() {
    const keyword = searchInput.value.trim();
    productTableBody.innerHTML = `
        <tr>
            <td colspan="5" class="text-center">
                Loading...
            </td>
        </tr>
    `;
    try {
        const response = await fetch(
            "api/search_products.php?search=" +
            encodeURIComponent(keyword)
        );

        if (!response.ok) {
            throw new Error("HTTP error: " + response.status);
        }
        const result = await response.json();

        if (!result.success || !Array.isArray(result.data)) {
            throw new Error("Invalid API response");
        }
        renderProducts(result.data);

    } catch (error) {
        console.error("AJAX Search Error:", error);
        productTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">
                    Unable to load products.
                </td>
            </tr>
        `;
    }
}

function renderProducts(products) {
    productTableBody.innerHTML = "";
    if (products.length === 0) {
        productTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted">
                    No products found.
                </td>
            </tr>
        `;
        return;
    }
    products.forEach(function(product) {
        const row = document.createElement("tr");
        const idCell = document.createElement("td");
        idCell.textContent = product.product_id;
        const nameCell = document.createElement("td");
        nameCell.textContent = product.product_name;
        const categoryCell = document.createElement("td");
        categoryCell.textContent = product.category_name;
        const priceCell = document.createElement("td");
        priceCell.textContent = Number(product.price).toLocaleString("vi-VN");
        const stockCell = document.createElement("td");
        stockCell.textContent = product.stock_quantity;
        row.appendChild(idCell);
        row.appendChild(nameCell);
        row.appendChild(categoryCell);
        row.appendChild(priceCell);
        row.appendChild(stockCell);
        productTableBody.appendChild(row);
    });
}
