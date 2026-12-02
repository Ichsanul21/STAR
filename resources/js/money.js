const formatMoney = (raw) => {
    const cleaned = String(raw).replace(/[^\d,]/g, '');
    const [integerPart, decimalPart] = cleaned.split(',');
    const integer = (integerPart || '').replace(/^0+(?=\d)/, '');
    const grouped = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    if (decimalPart !== undefined) {
        return `${grouped},${decimalPart.slice(0, 2)}`;
    }

    return grouped;
};

document.querySelectorAll('[data-money]').forEach((input) => {
    if (input.value) {
        input.value = formatMoney(input.value);
    }

    input.addEventListener('input', () => {
        input.value = formatMoney(input.value);
    });
});
