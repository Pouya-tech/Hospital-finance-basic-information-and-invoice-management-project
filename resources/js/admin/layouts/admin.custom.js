/**
 * =================================================
 * Admin Form Custom Scripts
 * =================================================
 */

document.addEventListener('DOMContentLoaded', function () {
    // Example: Simple client-side check or focus management for the create form
    const categoryInput = document.getElementById('name');
    if (categoryInput) {
        categoryInput.focus();
    }
});


/**
 * =================================================
 * SweetAlert Delete Confirmation Modal
 * =================================================
 */

document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent direct form submission

            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: 'بعد از حذف این آیتم دیگر قابل بازیابی نخواهد بود!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6', // آبی برای دکمه حذف/تأیید
                cancelButtonColor: '#ef4444',  // قرمز برای انصراف
                confirmButtonText: 'حذف کن',
                cancelButtonText: 'انصراف',
                reverseButtons: false
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // If confirmed, submit the form normally
                }
            });
        });
    });
});
