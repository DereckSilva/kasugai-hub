/**
 * Formata o CNPJ enquanto é digitado (00.000.000/0000-00).
 * Aceita letras nas 12 primeiras posições, por causa do CNPJ alfanumérico.
 */
export function formatCnpj(value) {
    const characters = value.toUpperCase().replace(/[^0-9A-Z]/g, '').slice(0, 14);

    return characters
        .replace(/^(.{2})(.)/, '$1.$2')
        .replace(/^(.{2})\.(.{3})(.)/, '$1.$2.$3')
        .replace(/^(.{2})\.(.{3})\.(.{3})(.)/, '$1.$2.$3/$4')
        .replace(/^(.{2})\.(.{3})\.(.{3})\/(.{4})(.)/, '$1.$2.$3/$4-$5');
}

/** Formata o celular com DDD enquanto é digitado ((00) 00000-0000). */
export function formatPhone(value) {
    const digits = value.replace(/\D/g, '').slice(0, 11);

    if (digits.length <= 2) {
        return digits.length ? `(${digits}` : '';
    }

    if (digits.length <= 7) {
        return `(${digits.slice(0, 2)}) ${digits.slice(2)}`;
    }

    return `(${digits.slice(0, 2)}) ${digits.slice(2, 7)}-${digits.slice(7)}`;
}
