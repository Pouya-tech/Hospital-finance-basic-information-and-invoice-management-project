// resources/js/admin/layouts/sidebar.js

document.addEventListener('DOMContentLoaded', function () {
    // ۱. تنظیم اسکرول‌بار
    const sidebarWrapper = document.querySelector('.sidebar-wrapper');
    const isMobile = window.innerWidth <= 992;

    if (
        sidebarWrapper &&
        globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
        !isMobile
    ) {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
                theme: 'os-theme-light',
                autoHide: 'leave',
                clickScroll: true,
            },
        });
    }

    // ۲. مدیریت مستقل و قطعی کلیک منوی «بیشتر»
    const moreBtn = document.getElementById('btn-toggle-more');
    if (moreBtn) {
        moreBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const parentLi = this.closest('.nav-item');
            if (parentLi) {
                parentLi.classList.toggle('menu-open');
            }
        });
    }
});
