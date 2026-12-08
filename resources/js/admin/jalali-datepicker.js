import DatePicker from 'modern-jalali-datepicker';
import 'modern-jalali-datepicker/style.css';

document.addEventListener('DOMContentLoaded', () => {
    const inputElement = document.querySelector('[data-jalali-birth-date]');

    if (!inputElement) return;

    new DatePicker({
        element: '[data-jalali-birth-date]',
        format: 'YYYY/MM/DD',
    });

    // اصلاح شده: حذف فاز capture (true) برای اجازه دادن به باز شدن تقویم
    document.addEventListener('click', function (event) {
        const calendarBox = event.target.closest('.pdp');
        const isInput = event.target.closest('[data-jalali-birth-date]');

        // اگر داخل تقویم کلیک شد، جلوی انتشار به document را بگیر تا پکیج آن را نبندد
        if (calendarBox && !isInput) {
            event.stopPropagation();
        }
    }); // true حذف شد
});
