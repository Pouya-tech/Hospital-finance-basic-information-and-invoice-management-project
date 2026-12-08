document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.querySelector(
        '[data-lte-toggle="sidebar"]'
    );

    const sidebarStorageKey = "admin-sidebar-collapsed";

    // اعمال وضعیت ذخیره‌شده هنگام ورود یا رفرش صفحه
    if (localStorage.getItem(sidebarStorageKey) === "true") {
        document.body.classList.add("sidebar-collapse");
    }

    if (!sidebarToggle) {
        return;
    }

    sidebarToggle.addEventListener("click", function (event) {
        event.preventDefault();

        const isCollapsed = document.body.classList.toggle("sidebar-collapse");

        // ذخیره وضعیت جدید
        localStorage.setItem(sidebarStorageKey, String(isCollapsed));
    });
});


// ==========================================
// 2. Fullscreen Toggle Icon Fix
// ==========================================
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.querySelector('[data-lte-toggle="fullscreen"]');
    if (toggleBtn) {
        const maximizeIcon = toggleBtn.querySelector(
            '[data-lte-icon="maximize"]',
        );
        const minimizeIcon = toggleBtn.querySelector(
            '[data-lte-icon="minimize"]',
        );

        toggleBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch((err) => {
                    console.error(
                        `Error attempting to enable fullscreen: ${err.message}`,
                    );
                });
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        });

        document.addEventListener("fullscreenchange", function () {
            if (document.fullscreenElement) {
                maximizeIcon?.style.setProperty("display", "none", "important");
                minimizeIcon?.style.setProperty(
                    "display",
                    "block",
                    "important",
                );
                minimizeIcon?.classList.remove("d-none");
            } else {
                maximizeIcon?.style.setProperty(
                    "display",
                    "block",
                    "important",
                );
                minimizeIcon?.style.setProperty("display", "none", "important");
                minimizeIcon?.classList.add("d-none");
            }
        });
    }
});

// light mode & dark mode & system default theme
(() => {
    "use strict";

    const getStoredTheme = () => localStorage.getItem("theme");
    const setStoredTheme = (theme) => localStorage.setItem("theme", theme);

    const getPreferredTheme = () => {
        const storedTheme = getStoredTheme();
        if (storedTheme) {
            return storedTheme;
        }
        return window.matchMedia("(prefers-color-scheme: dark)").matches
            ? "dark"
            : "light";
    };

    const setTheme = (theme) => {
        if (theme === "auto") {
            document.documentElement.setAttribute(
                "data-bs-theme",
                window.matchMedia("(prefers-color-scheme: dark)").matches
                    ? "dark"
                    : "light",
            );
        } else {
            document.documentElement.setAttribute("data-bs-theme", theme);
        }
    };

    // اعمال تم بلافاصله موقع لود
    setTheme(getPreferredTheme());

    const showActiveTheme = (theme, focus = false) => {
        const themeSwitcher = document.querySelector("#bd-theme");
        if (!themeSwitcher) return;

        const btnToActive = document.querySelector(
            `[data-bs-theme-value="${theme}"]`,
        );

        // مخفی کردن و نمایش آیکون اصلی در هدر
        const icons = themeSwitcher.querySelectorAll("[data-lte-theme-icon]");
        icons.forEach((icon) => {
            if (icon.getAttribute("data-lte-theme-icon") === theme) {
                icon.classList.remove("d-none");
            } else {
                icon.classList.add("d-none");
            }
        });

        // تنظیم تیک فعال در داخل منوی کشویی
        document
            .querySelectorAll("[data-bs-theme-value]")
            .forEach((element) => {
                element.classList.remove("active");
                element.setAttribute("aria-pressed", "false");
                const checkIcon = element.querySelector(".bi-check-lg");
                if (checkIcon) checkIcon.classList.add("d-none");
            });

        if (btnToActive) {
            btnToActive.classList.add("active");
            btnToActive.setAttribute("aria-pressed", "true");
            const checkIcon = btnToActive.querySelector(".bi-check-lg");
            if (checkIcon) checkIcon.classList.remove("d-none");
            if (focus) btnToActive.focus();
        }
    };

    // گوش دادن به تغییر تم سیستم در حالت خودکار
    window
        .matchMedia("(prefers-color-scheme: dark)")
        .addEventListener("change", () => {
            const storedTheme = getStoredTheme();
            if (storedTheme !== "light" && storedTheme !== "dark") {
                setTheme(getPreferredTheme());
                showActiveTheme(getPreferredTheme());
            }
        });

    window.addEventListener("DOMContentLoaded", () => {
        showActiveTheme(getPreferredTheme());

        // ثبت رویداد کلیک روی گزینه‌های روشن / تیره / خودکار
        document.querySelectorAll("[data-bs-theme-value]").forEach((toggle) => {
            toggle.addEventListener("click", () => {
                const theme = toggle.getAttribute("data-bs-theme-value");
                setStoredTheme(theme);
                setTheme(theme);
                showActiveTheme(theme, true);
            });
        });
    });
})();
