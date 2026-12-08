import Swal from 'sweetalert2';

document.addEventListener('submit', function (event) {
    const form = event.target.closest('form[data-confirm-delete]');

    if (!form) {
        return;
    }

    // ask about this
    if (form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    Swal.fire({
        title: 'ایا از حذف مطمئن هستید؟',
        text: 'این عملیات قابل بازگشت نیست.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن',
        cancelButtonText: 'انصراف',
        reverseButtons: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.requestSubmit();
        }
    });
});
