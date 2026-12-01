const searchInput = document.getElementById("searchInput");
const ajaxSearchBtn = document.getElementById("ajaxSearchBtn");
const productGrid = document.getElementById("productGrid");
const productImages = JSON.parse(productGrid.dataset.images);

ajaxSearchBtn.addEventListener("click", searchProducts);

function getProductImage(productName) {
    const name = productName.trim().toLowerCase().replace(/\s*-\s*lo\s+\d+$/, "");
    const fileName = Object.prototype.hasOwnProperty.call(productImages, name)
        ? productImages[name]
        : "default.jpg";
    return "assets/images/products/" + fileName;
}

function showMessage(message, isError = false) {
    const element = document.createElement("div");
    element.className = isError ? "product-message text-danger" : "product-message";
    element.textContent = message;
    productGrid.replaceChildren(element);
}

async function searchProducts() {
    const keyword = searchInput.value.trim();
    showMessage("Loading...");
    ajaxSearchBtn.disabled = true;
    try {
        const response = await fetch("api/search_products.php?search=" + encodeURIComponent(keyword));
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
        showMessage("Unable to load products.", true);
    } finally {
        ajaxSearchBtn.disabled = false;
    }
}

function renderProducts(products) {
    if (products.length === 0) {
        showMessage("No products found.");
        return;
    }
    const fragment = document.createDocumentFragment();
    products.forEach(function (product) {
        const card = document.createElement("article");
        card.className = "product-card";
        const image = document.createElement("img");
        image.src = getProductImage(product.product_name);
        image.alt = product.product_name;
        image.loading = "lazy";
        const category = document.createElement("span");
        category.className = "product-category";
        category.textContent = product.category_name;
        const name = document.createElement("h3");
        name.className = "product-name";
        name.textContent = product.product_name;
        const price = document.createElement("span");
        price.className = "product-price";
        price.textContent = Number(product.price).toLocaleString("vi-VN", { maximumFractionDigits: 0 }) + " ₫";
        const stock = document.createElement("span");
        stock.className = "product-stock";
        stock.textContent = product.stock_quantity + " in stock · #" + product.product_id;
        card.appendChild(image);
        card.appendChild(category);
        card.appendChild(name);
        card.appendChild(price);
        card.appendChild(stock);
        fragment.appendChild(card);
    });
    productGrid.replaceChildren(fragment);
}