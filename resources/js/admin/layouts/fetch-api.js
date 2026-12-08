document.addEventListener('DOMContentLoaded', () => {
    // بررسی کن آیا المانی با کلاس خطا وجود دارد
    const firstError = document.querySelector('.is-invalid, .invalid-feedback');
    if (firstError) {
        // نرم اسکرول کن به سمت همان فیلد
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // فوکوس روی اینپوت خطا دار
        if (firstError.tagName === 'INPUT' || firstError.tagName === 'SELECT' || firstError.tagName === 'TEXTAREA') {
            firstError.focus();
        }
    }
});
