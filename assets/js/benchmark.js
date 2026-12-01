const benchmarkForm = document.getElementById("benchmarkForm");
const methodSelect = document.getElementById("methodSelect");
const searchInput = document.getElementById("searchInput");
const runTestBtn = document.getElementById("runTestBtn");
const benchmarkTableBody = document.getElementById("benchmarkTableBody");
const benchmarkStatus = document.getElementById("benchmarkStatus");
function setStatus(message, type = "info") {
    benchmarkStatus.className = `alert alert-${type} mt-3 mb-0`;
    benchmarkStatus.textContent = message;
}
benchmarkForm.addEventListener("submit", function(event) {
    const method = methodSelect.value;
    if (method === "reload") {
        return;
    }
    event.preventDefault();
    if (method === "ajax") {
        runAjaxBenchmark();
    } else if (method === "polling") {
        setStatus("Long Polling is not integrated yet.", "warning");
    }
});

async function runAjaxBenchmark() {
    const keyword = searchInput.value.trim();
    runTestBtn.disabled = true;
    runTestBtn.textContent = "Loading...";
    setStatus("Loading products using AJAX...");
    try {
        const url = "api/search_products.php?search="
            + encodeURIComponent(keyword);
        const response = await fetch(url, {
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("HTTP error: " + response.status);
        }
        const result = await response.json();
        if (!result.success || !Array.isArray(result.data)) {
            throw new Error("Invalid API response");
        }
        renderBenchmarkProducts(result.data);
        setStatus(
            "AJAX completed. The page was not reloaded.",
            "success"
        );

    } catch (error) {
        console.error("AJAX Error:", error);
        setStatus("Unable to load products.", "danger");

    } finally {
        runTestBtn.disabled = false;
        runTestBtn.textContent = "Run Test";
    }
}

function renderBenchmarkProducts(products) {
    benchmarkTableBody.innerHTML = "";

    if (products.length === 0) {
        benchmarkTableBody.innerHTML = `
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
        const cells = [
            product.product_id,
            product.product_name,
            product.category_name,
            Number(product.price).toLocaleString("vi-VN"),
            product.stock_quantity
        ];

        cells.forEach(function(value) {
            const cell = document.createElement("td");
            cell.textContent = value;
            row.appendChild(cell);
        });
        benchmarkTableBody.appendChild(row);
    });
}