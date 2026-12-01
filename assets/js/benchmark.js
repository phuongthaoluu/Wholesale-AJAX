const benchmarkForm = document.getElementById("benchmarkForm");
const methodSelect = document.getElementById("methodSelect");
const searchInput = document.getElementById("searchInput");
const runTestBtn = document.getElementById("runTestBtn");
const benchmarkTableBody = document.getElementById("benchmarkTableBody");
const benchmarkStatus = document.getElementById("benchmarkStatus");
let sinceVersion = Number(benchmarkForm.dataset.version);
let pollingActive = false;
let pollingController = null;
function setStatus(message, type = "info") {
    benchmarkStatus.className = `alert alert-${type} mt-3 mb-0`;
    benchmarkStatus.textContent = message;
}

benchmarkForm.addEventListener("submit", function(event) {
    const method = methodSelect.value;
    if (method === "reload") {
        stopPolling();
        return;
    }
    event.preventDefault();
    if (method === "ajax") {
        stopPolling();
        runAjaxBenchmark();
    } else if (method === "polling") {
        if (pollingActive) {
            stopPolling();
            setStatus("Long Polling stopped.", "secondary");
        } else {
            startPolling();
        }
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
async function requestLongPolling(signal) {
    const url = "api/long_poll.php?since_version="
        + encodeURIComponent(sinceVersion);
    const response = await fetch(url, {
        cache: "no-store",
        signal: signal
    });
    if (!response.ok) {
        throw new Error("HTTP error: " + response.status);
    }
    const result = await response.json();
    if (!result.success || !result.data) {
        throw new Error("Invalid Long Polling response");
    }
    return result.data;
}

async function loadPollingProducts(keyword, signal) {
    const url = "api/search_products.php?search="
        + encodeURIComponent(keyword);
    const response = await fetch(url, {
        cache: "no-store",
        signal: signal
    });

    if (!response.ok) {
        throw new Error("HTTP error: " + response.status);
    }
    const result = await response.json();
    if (!result.success || !Array.isArray(result.data)) {
        throw new Error("Invalid API response");
    }
    return result.data;
}

async function startPolling() {
    if (pollingActive) {
        return;
    }
    pollingActive = true;
    pollingController = new AbortController();
    const controller = pollingController;
    const keyword = searchInput.value.trim();
    runTestBtn.textContent = "Stop Polling";
    searchInput.disabled = true;
    setStatus("Starting Long Polling...");
    try {
        const products = await loadPollingProducts(
            keyword,
            controller.signal
        );
        if (controller.signal.aborted) {
            return;
        }
        renderBenchmarkProducts(products);
    } catch (error) {
        if (!controller.signal.aborted) {
            console.error("Loading Error:", error);
            stopPolling();
            setStatus("Unable to load products.", "danger");
        }
        return;
    }
    while (pollingActive && !controller.signal.aborted) {
        try {
            setStatus("Long Polling: waiting for changes...");
            const signal = AbortSignal.any([
                controller.signal,
                AbortSignal.timeout(35000)
            ]);
            const data = await requestLongPolling(signal);
            if (controller.signal.aborted) {
                break;
            }
            if (data.timeout) {
                continue;
            }
            const products = await loadPollingProducts(
                keyword,
                signal
            );
            if (controller.signal.aborted) {
                break;
            }
            renderBenchmarkProducts(products);
            sinceVersion = Number(data.version);
            setStatus(
                "Product changes detected. Table updated automatically.",
                "success"
            );
        } catch (error) {
            if (controller.signal.aborted) {
                break;
            }
            console.error("Long Polling Error:", error);
            setStatus(
                "Connection error. Retrying in 3 seconds.",
                "warning"
            );
            await new Promise(function(resolve) {
                setTimeout(resolve, 3000);
            });
        }
    }
}

function stopPolling() {
    pollingActive = false;
    if (pollingController !== null) {
        pollingController.abort();
        pollingController = null;
    }
    runTestBtn.textContent = "Run Test";
    searchInput.disabled = false;
}


methodSelect.addEventListener("change", function() {
    stopPolling();
    setStatus("Select a method and click Run Test.");
});
window.addEventListener("pagehide", function() {
    stopPolling();
});
