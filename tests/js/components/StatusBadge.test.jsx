import { render, screen } from '@testing-library/react';
import StatusBadge from '@/components/ui/StatusBadge';

test.each([
    ['Em reparo', 'text-status-info'],
    ['Aguardando peça', 'text-status-warning'],
    ['Orçamento recusado', 'text-status-danger'],
    ['Pronto para retirada', 'text-status-success'],
    ['Produto arquivado', 'text-status-neutral'],
])('usa a cor do status "%s"', (status, colorClass) => {
    render(<StatusBadge status={status} />);

    expect(screen.getByText(status)).toHaveClass(colorClass);
});

test('usa a cor neutra para um status desconhecido', () => {
    render(<StatusBadge status="Status novo" />);

    expect(screen.getByText('Status novo')).toHaveClass('text-status-neutral');
});
