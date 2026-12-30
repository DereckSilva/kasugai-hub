import { render, screen } from '@testing-library/react';
import Pagination from '@/components/ui/Pagination';

const paginator = { from: 11, to: 20, total: 25, current_page: 2, last_page: 3 };

test('mostra o intervalo e liga as páginas vizinhas', () => {
    render(<Pagination paginator={{ ...paginator, prev_page_url: '/ordens?page=1', next_page_url: '/ordens?page=3' }} />);

    expect(screen.getByText('11–20 de 25 ordens')).toBeInTheDocument();
    expect(screen.getByText('2 / 3')).toBeInTheDocument();
    expect(screen.getByRole('link', { name: 'Página anterior' })).toHaveAttribute('href', '/ordens?page=1');
    expect(screen.getByRole('link', { name: 'Próxima página' })).toHaveAttribute('href', '/ordens?page=3');
});

test('desativa os controles quando não há página vizinha', () => {
    render(<Pagination paginator={{ ...paginator, prev_page_url: null, next_page_url: null }} />);

    expect(screen.queryByRole('link')).not.toBeInTheDocument();
    expect(screen.getByLabelText('Página anterior')).toHaveAttribute('aria-disabled', 'true');
    expect(screen.getByLabelText('Próxima página')).toHaveAttribute('aria-disabled', 'true');
});

test('mostra zero quando a lista está vazia', () => {
    render(<Pagination paginator={{ from: null, to: null, total: 0, current_page: 1, last_page: 1 }} />);

    expect(screen.getByText('0–0 de 0 ordens')).toBeInTheDocument();
});
