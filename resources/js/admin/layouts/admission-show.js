document.addEventListener('DOMContentLoaded', () => {
    const displayInput = document.getElementById('base_price_display');
    const rawInput = document.getElementById('base_price');

    if (!displayInput || !rawInput) return;

    const formatPrice = (value) => {
        const digits = value.replace(/\D/g, '');

        return digits
            ? Number(digits).toLocaleString('en-US')
            : '';
    };

    displayInput.addEventListener('input', () => {
        const digits = displayInput.value.replace(/\D/g, '');

        displayInput.value = formatPrice(digits);
        rawInput.value = digits;
    });
});
