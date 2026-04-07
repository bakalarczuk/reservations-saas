export function formatPhone(value) {
    // Strip everything except digits and leading +
    let digits = value.replace(/[^\d+]/g, '');

    // Ensure starts with +
    if (!digits.startsWith('+')) {
        digits = '+' + digits;
    }

    const raw = digits.replace('+', '');

    // Format: +XX XXX XXX XXX
    let formatted = '+';
    if (raw.length > 0) formatted += raw.substring(0, 2);
    if (raw.length > 2) formatted += ' ' + raw.substring(2, 5);
    if (raw.length > 5) formatted += ' ' + raw.substring(5, 8);
    if (raw.length > 8) formatted += ' ' + raw.substring(8, 11);

    return formatted;
}

export function onPhoneInput(event, form, field = 'guest_phone') {
    form[field] = formatPhone(event.target.value);
}
