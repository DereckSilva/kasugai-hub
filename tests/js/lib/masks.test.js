import { formatCnpj, formatPhone } from '@/lib/masks';

test.each([
    ['11', '11'],
    ['112', '11.2'],
    ['11222333', '11.222.333'],
    ['112223330001', '11.222.333/0001'],
    ['11222333000181', '11.222.333/0001-81'],
    ['11.222.333/0001-8199', '11.222.333/0001-81'],
    ['12abc34501de35', '12.ABC.345/01DE-35'],
])('formata o CNPJ "%s" como "%s"', (typed, formatted) => {
    expect(formatCnpj(typed)).toBe(formatted);
});

test.each([
    ['', ''],
    ['1', '(1'],
    ['11987', '(11) 987'],
    ['11987654321', '(11) 98765-4321'],
    ['(11) 98765-432199', '(11) 98765-4321'],
])('formata o telefone "%s" como "%s"', (typed, formatted) => {
    expect(formatPhone(typed)).toBe(formatted);
});
