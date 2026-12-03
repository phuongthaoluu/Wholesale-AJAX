
const workspaceShell = document.getElementById("workspaceShell");
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebarOverlay = document.getElementById("sidebarOverlay");
const mobileScreen = window.matchMedia("(max-width: 768px)");
const sidebarStorageKey = "bellasally-sidebar-collapsed";

function getSidebarPreference() {
    try {
        return localStorage.getItem(sidebarStorageKey) === "true";
    } catch (error) {
        return false;
    }
}
function saveSidebarPreference(collapsed) {
    try {
        localStorage.setItem(sidebarStorageKey, String(collapsed));
    } catch (error) {
        return;
    }
}
function updateSidebarButton() {
    const expanded = mobileScreen.matches
        ? workspaceShell.classList.contains("sidebar-open")
        : !workspaceShell.classList.contains("sidebar-collapsed");
    sidebarToggle.setAttribute("aria-expanded", String(expanded));
    sidebarToggle.setAttribute("aria-label", expanded ? "Collapse sidebar" : "Expand sidebar");
}
function initializeSidebar() {
    workspaceShell.classList.remove("sidebar-open");
    workspaceShell.classList.toggle(
        "sidebar-collapsed",
        !mobileScreen.matches && getSidebarPreference()
    );
    updateSidebarButton();
}
function closeMobileSidebar() {
    workspaceShell.classList.remove("sidebar-open");
    updateSidebarButton();
}
function toggleSidebar() {
    if (mobileScreen.matches) {
        workspaceShell.classList.toggle("sidebar-open");
    } else {
        const collapsed = workspaceShell.classList.toggle("sidebar-collapsed");
        saveSidebarPreference(collapsed);
    }
    updateSidebarButton();
}
if (workspaceShell && sidebarToggle && sidebarOverlay) {
    initializeSidebar();
    sidebarToggle.addEventListener("click", toggleSidebar);
    sidebarOverlay.addEventListener("click", closeMobileSidebar);
    mobileScreen.addEventListener("change", initializeSidebar);
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && workspaceShell.classList.contains("sidebar-open")) {
            closeMobileSidebar();
            sidebarToggle.focus();
        }
    });
}