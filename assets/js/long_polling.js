// Long Polling client.
// applyProduct() and updateSummary() are defined in inventory.js.

const liveStatus = document.getElementById('liveStatus');
const activityList = document.getElementById('activityList');
const tableWrapper = document.getElementById('tableWrapper');

const RETRY_DELAY = 3000;       // wait 3 s before retrying after an error
const CLIENT_TIMEOUT = 35000;   // longer than the server timeout (25 s)

// Version of the data that is already on the screen
let sinceVersion = Number(liveStatus.dataset.version);
let requestCount = 0;

function setLiveStatus(text, type) {
    liveStatus.textContent = text;
    liveStatus.className = `badge rounded-pill text-bg-${type}`;
}

function addActivity(message, type) {
    const item = document.createElement('li');
    item.className = `list-group-item list-group-item-${type} small`;
    item.textContent = `${new Date().toLocaleTimeString('en-GB')} · ${message}`;

    activityList.prepend(item);

    // Keep only the 20 newest lines
    while (activityList.children.length > 20) {
        activityList.lastElementChild.remove();
    }

    console.log(item.textContent);
}

function showChanges(products) {
    let lastRow = null;

    products.forEach(product => {
        lastRow = applyProduct(product);
    });

    updateSummary();

    // Scroll inside the table so the changed row can be seen
    if (lastRow) {
        tableWrapper.scrollTop = lastRow.offsetTop - tableWrapper.clientHeight / 2;
    }
}

async function longPoll() {
    requestCount += 1;
    const requestNumber = requestCount;
    const startTime = performance.now();
    let nextDelay = 0;

    try {
        // The server holds this request until data changes or it times out
        const response = await fetch(
            `../api/long_poll.php?since_version=${sinceVersion}`,
            { cache: 'no-store', signal: AbortSignal.timeout(CLIENT_TIMEOUT) }
        );
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || `HTTP error ${response.status}`);
        }

        const data = result.data;
        const waitTime = ((performance.now() - startTime) / 1000).toFixed(2);

        if (data.timeout) {
            addActivity(`#${requestNumber} Timeout after ${waitTime} s, no change`, 'light');
        } else {
            const domStart = performance.now();
            showChanges(data.products);
            const domTime = (performance.now() - domStart).toFixed(1);

            // Valid when browser and database run on the same computer
            const delay = Date.now() - data.changed_at_ms;

            sinceVersion = data.version;

            const names = data.products.length === 1
                ? `${data.products[0].product_name} → stock ${data.products[0].stock_quantity}`
                : `${data.products.length} products changed`;

            addActivity(
                `#${requestNumber} ${names} | waited ${waitTime} s | delay ${delay} ms | DOM ${domTime} ms`,
                'success'
            );
        }
        setLiveStatus('Live', 'success')
        
    } catch (error) {
        console.error('Long Polling error:', error);
        setLiveStatus('Reconnecting...', 'warning');
        addActivity(`#${requestNumber} Connection error, retrying in 3 s`, 'warning');
        nextDelay = RETRY_DELAY;
    }

    // Send the next request only AFTER this one has finished
    setTimeout(longPoll, nextDelay);
}

longPoll();
