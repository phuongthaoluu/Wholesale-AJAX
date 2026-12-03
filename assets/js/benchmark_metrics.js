
(() => {
    const $ = id => document.getElementById(id);
    const form = $("measurementForm");
    const mode = $("measurementMode");
    const method = $("measurementMethod");
    const keyword = $("measurementKeyword");
    const scenario = $("measurementScenario");
    const size = $("measurementSize");
    const total = $("measurementTotal");
    const ttfb = $("measurementTTFB");
    const dom = $("measurementDom");
    const key = "bellasally-benchmark-records-v2:" + location.pathname;
    const pendingKey = "bellasally-benchmark-pending:" + location.pathname;
    const modeKey = "bellasally-benchmark-mode:" + location.pathname;
    const methods = {
        reload: "Full Reload",
        ajax: "AJAX Fetch",
        polling: "Long Polling"
    };
    const scenarios = {
        search: "Search",
        update: "Stock update",
        timeout: "Polling timeout"
    };
    const domValues = [
        "Full-page reload",
        "Partial DOM update",
        "No DOM update"
    ];
    const valid = n => typeof n === "number" && Number.isFinite(n) && n >= 0;
    const auto = () => mode.value === "auto";
    let records = [];
    if (typeof performance.setResourceTimingBufferSize === "function") {
        performance.setResourceTimingBufferSize(5000);
    }
    function notify(text, error = false) {
        $("measurementMessage").textContent = text;
        $("measurementMessage").style.color = error ? "#B4233B" : "#237943";
    }
    function readRecords() {
        const stored = JSON.parse(localStorage.getItem(key) || "[]");
        return Array.isArray(stored) ? stored.filter(r =>
            r &&
            ["auto", "manual"].includes(r.source) &&
            Object.hasOwn(methods, r.method) &&
            Object.hasOwn(scenarios, r.scenario) &&
            typeof r.keyword === "string" &&
            valid(r.size) &&
            valid(r.ttfb) &&
            (r.total === null || valid(r.total)) &&
            (r.domMs === null || valid(r.domMs)) &&
            domValues.includes(r.dom) &&
            typeof r.time === "string"
        ) : [];
    }
    try {
        records = readRecords();
        if (localStorage.getItem(modeKey) === "manual") {
            mode.value = "manual";
        }
    } catch (error) {
        notify("Browser storage could not be read.", true);
    }
    function persist() {
        try {
            localStorage.setItem(key, JSON.stringify(records));
            return true;
        } catch (error) {
            return false;
        }
    }
    function updateScenario() {
        const previous = scenario.value;
        const available = method.value === "polling"
            ? ["search", "update", "timeout"]
            : ["search", "update"];
        scenario.replaceChildren(
            ...available.map(v => new Option(scenarios[v], v))
        );
        scenario.value = available.includes(previous) ? previous : "search";
        updateScope();
    }
    function updateScope() {
        const polling = method.value === "polling";
        const primary = method.value === "reload"
            ? "benchmark.php document"
            : polling && scenario.value !== "search"
                ? "long_poll.php"
                : "search_products.php";
        let hint = "Primary request: " + primary +
            ". Transfer size in kB (1 kB = 1000 bytes), TTFB in ms.";
        if (polling && scenario.value === "update") {
            hint += " Total includes the poll response and follow-up search. TTFB includes the waiting period.";
        } else if (polling && scenario.value === "timeout") {
            hint += " Completed server timeout only; no DOM update.";
        } else if (polling) {
            hint += " Initial search only.";
        } else if (method.value === "reload") {
            hint += " Total covers the document and page-load resources; auto total is blank if CDN transfer sizes are unavailable.";
        }
        $("measurementScope").textContent = hint;
    }
    function applyMode() {
        [
            method,
            keyword,
            scenario,
            size,
            total,
            ttfb,
            dom,
            $("saveMeasurement")
        ].forEach(el => el.disabled = auto());
        if (!auto()) {
            notify("Manual mode: enter measurements verified in Chrome DevTools.");
        }
    }
    function fmt(n) {
        return valid(n) ? Number(n.toFixed(3)).toString() : "—";
    }
    function row(body, cells) {
        const tr = document.createElement("tr");
        cells.forEach(value => {
            const td = document.createElement("td");
            if (value instanceof Node) {
                td.appendChild(value);
            } else {
                td.textContent = value;
            }
            tr.appendChild(td);
        });
        body.appendChild(tr);
    }
    function empty(body, cols, text) {
        const tr = document.createElement("tr");
        const td = document.createElement("td");
        td.colSpan = cols;
        td.className = "text-center text-muted py-3";
        td.textContent = text;
        tr.appendChild(td);
        body.appendChild(tr);
    }
    function sourceName(r) {
        return r.source === "auto" ? "Auto" : "Manual";
    }
    function render() {
        const rows = $("measurementRows");
        const averages = $("measurementAverages");
        rows.replaceChildren();
        averages.replaceChildren();
        const groups = new Map();
        records.forEach((r, i) => {
            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "btn btn-sm btn-outline-secondary";
            remove.textContent = "Delete";
            remove.addEventListener("click", () => {
                if (!confirm("Delete this measurement?")) return;
                records.splice(i, 1);
                const saved = persist();
                render();
                notify(
                    saved ? "Record deleted." : "Storage could not be updated.",
                    !saved
                );
            });
            row(rows, [
                i + 1,
                sourceName(r),
                methods[r.method],
                scenarios[r.scenario],
                r.keyword || "(all)",
                fmt(r.size),
                fmt(r.total),
                fmt(r.ttfb),
                r.dom,
                fmt(r.domMs),
                remove
            ]);
            const gkey = JSON.stringify([
                r.source,
                r.method,
                r.scenario,
                r.keyword
            ]);
            if (!groups.has(gkey)) {
                groups.set(gkey, {
                    source: r.source,
                    method: r.method,
                    scenario: r.scenario,
                    keyword: r.keyword,
                    count: 0,
                    size: 0,
                    ttfb: 0,
                    total: 0,
                    totalCount: 0
                });
            }
            const g = groups.get(gkey);
            g.count++;
            g.size += r.size;
            g.ttfb += r.ttfb;
            if (r.total !== null) {
                g.total += r.total;
                g.totalCount++;
            }
        });
        groups.forEach(g => row(averages, [
            sourceName(g),
            methods[g.method],
            scenarios[g.scenario],
            g.keyword || "(all)",
            g.count,
            fmt(g.size / g.count),
            g.totalCount
                ? fmt(g.total / g.totalCount) + " (n=" + g.totalCount + ")"
                : "—",
            fmt(g.ttfb / g.count)
        ]));
        if (!records.length) {
            empty(rows, 11, "No experiment records yet.");
            empty(averages, 8, "Run a test or save a manual measurement.");
        }
        $("measurementCount").textContent =
            records.length + (records.length === 1 ? " run" : " runs");
        $("exportMeasurements").disabled = !records.length;
        $("clearMeasurements").disabled = !records.length;
    }
    function fill(r) {
        method.value = r.method;
        keyword.value = r.keyword;
        updateScenario();
        scenario.value = r.scenario;
        updateScope();
        size.value = fmt(r.size);
        total.value = r.total === null ? "" : fmt(r.total);
        ttfb.value = fmt(r.ttfb);
        dom.value = r.dom;
    }
    function save(r) {
        records.push(r);
        const saved = persist();
        render();
        notify(
            saved
                ? (r.source === "auto"
                    ? "Automatically measured and saved: " + scenarios[r.scenario] + "."
                    : "Manual result saved.")
                : "Result saved in memory only. Export CSV before leaving.",
            !saved
        );
    }
    function entryStats(entry) {
        if (
            !entry ||
            !valid(entry.transferSize) ||
            !valid(entry.requestStart) ||
            entry.requestStart <= 0 ||
            !valid(entry.responseStart) ||
            entry.responseStart < entry.requestStart
        ) {
            return null;
        }
        return {
            size: entry.transferSize / 1000,
            ttfb: entry.responseStart - entry.requestStart
        };
    }
    async function getEntry(timing) {
        const url = new URL(timing.url, location.href).href;
        for (let attempt = 0; attempt < 10; attempt++) {
            const entries = performance
                .getEntriesByName(url, "resource")
                .filter(e =>
                    e.initiatorType === "fetch" &&
                    e.startTime >= timing.start &&
                    e.startTime <= timing.end &&
                    e.responseEnd <= timing.end + 1
                );
            if (entries.length === 1) return entries[0];
            if (entries.length > 1) return null;
            await new Promise(resolve => setTimeout(resolve, 25));
        }
        return null;
    }
    let generation = 0;
    async function record(m, s, k, primary, followup, domMs) {
        if (!auto()) return;
        const currentGeneration = generation;
        try {
            const [entry, next] = await Promise.all([
                getEntry(primary),
                followup ? getEntry(followup) : Promise.resolve(null)
            ]);
            if (currentGeneration !== generation || !auto()) return;
            const stats = entryStats(entry);
            const followStats = followup ? entryStats(next) : null;
            if (!stats || (followup && !followStats)) {
                notify(
                    "Timing data unavailable. Use Manual Measurement for this request.",
                    true
                );
                return;
            }
            const r = {
                source: "auto",
                method: m,
                scenario: s,
                keyword: k,
                size: stats.size,
                total: stats.size + (followStats ? followStats.size : 0),
                ttfb: stats.ttfb,
                dom: s === "timeout"
                    ? "No DOM update"
                    : "Partial DOM update",
                domMs,
                time: new Date().toISOString()
            };
            fill(r);
            save(r);
        } catch (error) {
            notify(
                "Automatic measurement failed. Use Manual Measurement.",
                true
            );
        }
    }
    function prepareReload(k) {
        try {
            sessionStorage.removeItem(pendingKey);
            if (auto()) {
                sessionStorage.setItem(
                    pendingKey,
                    JSON.stringify({
                        keyword: k.trim(),
                        time: Date.now()
                    })
                );
            }
        } catch (error) {
            notify(
                "Cannot record Full Reload: session storage is unavailable.",
                true
            );
        }
    }
    function collectReload() {
        try {
            const pending = JSON.parse(
                sessionStorage.getItem(pendingKey) || "null"
            );
            sessionStorage.removeItem(pendingKey);
            if (!pending || !auto()) return;
            const params = new URLSearchParams(location.search);
            const nav = performance.getEntriesByType("navigation")[0];
            if (
                !nav ||
                nav.type === "back_forward" ||
                params.get("method") !== "reload" ||
                (params.get("search") || "").trim() !== pending.keyword ||
                performance.timeOrigin < pending.time - 50 ||
                Date.now() - pending.time > 120000
            ) {
                return;
            }
            const stats = entryStats(nav);
            if (!stats) {
                notify(
                    "Navigation timing unavailable. Enter the DevTools values manually.",
                    true
                );
                return;
            }
            const resources = performance
                .getEntriesByType("resource")
                .filter(e =>
                    e.startTime <= nav.loadEventEnd &&
                    e.responseEnd <= nav.loadEventEnd
                );
            const complete = nav.loadEventEnd > 0 && resources.every(e =>
                valid(e.transferSize) &&
                (
                    new URL(e.name, location.href).origin === location.origin ||
                    e.transferSize > 0 ||
                    e.responseStart > 0
                )
            );
            const combined = complete
                ? stats.size + resources.reduce(
                    (sum, e) => sum + e.transferSize / 1000,
                    0
                )
                : null;
            const r = {
                source: "auto",
                method: "reload",
                scenario: "search",
                keyword: pending.keyword,
                size: stats.size,
                total: combined,
                ttfb: stats.ttfb,
                dom: "Full-page reload",
                domMs: null,
                time: new Date().toISOString()
            };
            fill(r);
            save(r);
            if (combined === null) {
                $("measurementMessage").textContent +=
                    " Total transfer unavailable (restricted resource timing); check DevTools.";
            }
        } catch (error) {
            notify(
                "Navigation timing could not be recorded. Use Manual Measurement.",
                true
            );
        }
    }
    mode.addEventListener("change", () => {
        generation++;
        try {
            localStorage.setItem(modeKey, mode.value);
        } catch (error) {}
        applyMode();
        if (auto()) {
            notify("Auto mode enabled. Run a test to measure and save results.");
        }
    });
    method.addEventListener("change", updateScenario);
    scenario.addEventListener("change", updateScope);
    $("methodSelect").addEventListener("change", () => {
        if (!auto()) {
            method.value = $("methodSelect").value;
            updateScenario();
        }
    });
    $("benchmarkForm").addEventListener("submit", () => {
        if (!auto() && !$("runTestBtn").disabled) {
            method.value = $("methodSelect").value;
            keyword.value = $("searchInput").value.trim();
            updateScenario();
        }
    }, true);
    form.addEventListener("submit", event => {
        event.preventDefault();
        if (auto() || !form.reportValidity()) return;
        const r = {
            source: "manual",
            method: method.value,
            scenario: scenario.value,
            keyword: keyword.value.trim(),
            size: size.valueAsNumber,
            total: total.value === "" ? null : total.valueAsNumber,
            ttfb: ttfb.valueAsNumber,
            dom: dom.value,
            domMs: null,
            time: new Date().toISOString()
        };
        if (
            !valid(r.size) ||
            !valid(r.ttfb) ||
            (
                r.total !== null &&
                (!valid(r.total) || r.total < r.size)
            ) ||
            !domValues.includes(r.dom)
        ) {
            notify(
                "Enter non-negative values; total must be at least the primary request size.",
                true
            );
            return;
        }
        save(r);
        size.value = "";
        total.value = "";
        ttfb.value = "";
        dom.value = "";
    });
    $("clearMeasurements").addEventListener("click", () => {
        if (!confirm("Delete all experiment records? Export CSV first if needed.")) {
            return;
        }
        generation++;
        records = [];
        const saved = persist();
        render();
        size.value = total.value = ttfb.value = dom.value = "";
        notify(
            saved
                ? "History cleared. Active polling may generate new records."
                : "Storage could not be updated.",
            !saved
        );
    });
    function csvCell(value) {
        let text = String(value ?? "");
        if (
            typeof value === "string" &&
            /^[\s]*[=+@-]/.test(text)
        ) {
            text = "'" + text;
        }
        return '"' + text.replace(/"/g, '""') + '"';
    }
    $("exportMeasurements").addEventListener("click", () => {
        const rows = [[
            "Run",
            "Source",
            "Method",
            "Scenario",
            "Keyword",
            "Primary Size (kB)",
            "Total Related Transfer (kB)",
            "Primary TTFB (ms)",
            "DOM Update",
            "DOM JS (ms)",
            "Recorded At (UTC)"
        ]];
        records.forEach((r, i) => rows.push([
            i + 1,
            sourceName(r),
            methods[r.method],
            scenarios[r.scenario],
            r.keyword,
            r.size,
            r.total,
            r.ttfb,
            r.dom,
            r.domMs,
            r.time
        ]));
        const csv = rows
            .map(r => r.map(csvCell).join(","))
            .join("\r\n");
        const url = URL.createObjectURL(
            new Blob(["\uFEFF", csv], {
                type: "text/csv;charset=utf-8"
            })
        );
        const a = document.createElement("a");
        a.href = url;
        a.download =
            "benchmark-results-" +
            new Date().toISOString().slice(0, 10) +
            ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });
    window.BenchmarkMetrics = {
        record,
        prepareReload
    };
    updateScenario();
    if (records.length && auto()) {
        fill(records[records.length - 1]);
    }
    applyMode();
    render();
    if (document.readyState === "complete") {
        setTimeout(collectReload, 0);
    } else {
        window.addEventListener(
            "load",
            () => setTimeout(collectReload, 0),
            { once: true }
        );
    }
})();