
const searchInput = document.getElementById("searchInput");
const searchForm = document.getElementById("searchForm");
const searchMethod = document.getElementById("searchMethod");
const searchBtn = document.getElementById("searchBtn");
const reloadBtn = document.getElementById("reloadBtn");
const ajaxSearchBtn = document.getElementById("ajaxSearchBtn");
const productGrid = document.getElementById("productGrid");
const productImages = JSON.parse(productGrid.dataset.images);
const categoryFilter = document.getElementById("categoryFilter");
const categoryButtons = document.querySelectorAll(".category-btn");
const productCount = document.getElementById("productCount");
const filterEmpty = document.getElementById("filterEmpty");

reloadBtn.addEventListener("click", function () {
    selectMethod("reload");
});
ajaxSearchBtn.addEventListener("click", function () {
    selectMethod("ajax");
});
searchForm.addEventListener("submit", function (event) {
    if (searchMethod.value === "ajax") {
        event.preventDefault();
        if (!searchBtn.disabled) {
            searchProducts();
        }
    }
});
categoryButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        categoryFilter.value = button.dataset.category;
        applyCategoryFilter();
    });
});

function selectMethod(method) {
    searchMethod.value = method;
    reloadBtn.setAttribute("aria-pressed", String(method === "reload"));
    ajaxSearchBtn.setAttribute("aria-pressed", String(method === "ajax"));
}
function applyCategoryFilter() {
    const selected = categoryFilter.value;
    let count = 0;
    const cards = productGrid.querySelectorAll(".product-card");
    categoryButtons.forEach(function (button) {
        button.setAttribute("aria-pressed", String(button.dataset.category === selected));
    });
    cards.forEach(function (card) {
        card.hidden = selected !== "" && card.dataset.category !== selected;
        if (!card.hidden) {
            count++;
        }
    });
    filterEmpty.hidden = cards.length === 0 || count > 0;
    productCount.textContent = count + (count === 1 ? " product" : " products");
}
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
    filterEmpty.hidden = true;
    productCount.textContent = message === "No products found." ? "0 products" : "";
}
async function searchProducts() {
    const keyword = searchInput.value.trim();
    showMessage("Loading...");
    searchBtn.disabled = true;
    reloadBtn.disabled = true;
    ajaxSearchBtn.disabled = true;
    categoryButtons.forEach(button => button.disabled = true);
    try {
        const response = await fetch(
            "api/search_products.php?search=" + encodeURIComponent(keyword),
            { cache: "no-store" }
        );
        if (response.status === 401) {
            window.location.href = "login.php";
            return;
        }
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
        searchBtn.disabled = false;
        reloadBtn.disabled = false;
        ajaxSearchBtn.disabled = false;
        categoryButtons.forEach(button => button.disabled = false);
    }
}
function renderProducts(products) {
    if (products.length === 0) {
        showMessage("No products found.");
        return;
    }
    const fragment = document.createDocumentFragment();
    products.forEach(function (product) {
        const pid = Number(product.product_id);
        const ratingValue = ((45 + (pid * 7 + 3) % 6) / 10).toFixed(1);
        const soldCount = 8000 + ((pid * 293 + 170) % 2001);
        const soldLabel = (Math.round(soldCount / 100) / 10).toFixed(1) + "k sold";

        const card = document.createElement("article");
        card.className = "product-card";
        card.dataset.category = product.category_name;

        const image = document.createElement("img");
        image.src = getProductImage(product.product_name);
        image.alt = product.product_name;
        image.loading = "lazy";

        const category = document.createElement("span");
        category.className = "product-category";
        category.textContent = product.category_name;

        const titleRow = document.createElement("div");
        titleRow.className = "product-title-row";

        const name = document.createElement("h3");
        name.className = "product-name";
        name.textContent = product.product_name;

        const rating = document.createElement("span");
        rating.className = "product-rating";
        rating.setAttribute("aria-label", "Rating " + ratingValue + " out of 5");

        const star = document.createElement("span");
        star.className = "star-icon";
        star.textContent = "★";
        star.setAttribute("aria-hidden", "true");

        const ratingText = document.createElement("span");
        ratingText.textContent = ratingValue;

        rating.append(star, ratingText);
        titleRow.append(name, rating);

        const priceRow = document.createElement("div");
        priceRow.className = "product-price-row";

        const price = document.createElement("span");
        price.className = "product-price";
        price.textContent = Number(product.price).toLocaleString(
            "vi-VN",
            { maximumFractionDigits: 0 }
        ) + " ₫";

        const sold = document.createElement("span");
        sold.className = "product-sold";
        sold.textContent = soldLabel;

        priceRow.append(price, sold);

        const stock = document.createElement("span");
        stock.className = "product-stock";
        stock.textContent = product.stock_quantity + " in stock · #" + product.product_id;

        card.append(image, category, titleRow, priceRow, stock);
        fragment.appendChild(card);
    });
    productGrid.replaceChildren(fragment);
    applyCategoryFilter();
}