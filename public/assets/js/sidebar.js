document.addEventListener("DOMContentLoaded", function () {
    const body = document.body;
    const sidebar = document.getElementById("adminSidebar");
    const overlay = document.querySelector("[data-sidebar-overlay]");

    const mobileToggle = document.getElementById("sidebarMobileToggle");
    const desktopToggle =
        document.getElementById("sidebarDesktopToggle") ||
        document.querySelector("[data-collapse-sidebar]");

    const COLLAPSED_KEY = "rgs_sidebar_collapsed";

    function isDesktop() {
        return window.innerWidth >= 992;
    }

    function openMobileSidebar() {
        if (!sidebar) return;

        sidebar.classList.add("show");
        body.classList.add("sidebar-open");

        if (overlay) {
            overlay.classList.add("show");
        }

        body.style.overflow = "hidden";
    }

    function closeMobileSidebar() {
        if (!sidebar) return;

        sidebar.classList.remove("show");
        body.classList.remove("sidebar-open");

        if (overlay) {
            overlay.classList.remove("show");
        }

        body.style.overflow = "";
    }

    function toggleMobileSidebar() {
        if (!sidebar) return;

        if (sidebar.classList.contains("show")) {
            closeMobileSidebar();
        } else {
            openMobileSidebar();
        }
    }

    function toggleDesktopSidebar() {
        if (!isDesktop()) {
            toggleMobileSidebar();
            return;
        }

        body.classList.toggle("sidebar-collapsed");

        const isCollapsed = body.classList.contains("sidebar-collapsed");
        localStorage.setItem(COLLAPSED_KEY, isCollapsed ? "1" : "0");
    }

    function restoreDesktopState() {
        if (isDesktop() && localStorage.getItem(COLLAPSED_KEY) === "1") {
            body.classList.add("sidebar-collapsed");
        }

        if (!isDesktop()) {
            body.classList.remove("sidebar-collapsed");
            closeMobileSidebar();
        }
    }

    restoreDesktopState();

    if (mobileToggle) {
        mobileToggle.addEventListener("click", function (event) {
            event.preventDefault();
            toggleMobileSidebar();
        });
    }

    if (desktopToggle) {
        desktopToggle.addEventListener("click", function (event) {
            event.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (overlay) {
        overlay.addEventListener("click", function () {
            closeMobileSidebar();
        });
    }

    document.addEventListener("click", function (event) {
        const dropdownButton = event.target.closest(".sidebar-dropdown");

        if (!dropdownButton) return;

        const group = dropdownButton.closest(".sidebar-group");

        if (!group) return;

        if (body.classList.contains("sidebar-collapsed") && isDesktop()) {
            body.classList.remove("sidebar-collapsed");
            localStorage.setItem(COLLAPSED_KEY, "0");
        }

        group.classList.toggle("open");
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeMobileSidebar();
        }
    });

    window.addEventListener("resize", function () {
        if (isDesktop()) {
            closeMobileSidebar();

            if (localStorage.getItem(COLLAPSED_KEY) === "1") {
                body.classList.add("sidebar-collapsed");
            }
        } else {
            body.classList.remove("sidebar-collapsed");
        }
    });
});