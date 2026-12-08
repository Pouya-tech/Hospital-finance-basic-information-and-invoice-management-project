// ==========================================

document.addEventListener("DOMContentLoaded", function () {
    // Bootstrap tabs initialization safeguard if needed
    const triggerTabList = document.querySelectorAll('#profile-tabs button');
    triggerTabList.forEach(triggerEl => {
        const tabTrigger = new bootstrap.Tab(triggerEl);
        triggerEl.addEventListener('click', event => {
            event.preventDefault();
            tabTrigger.show();
        });
    });
});
