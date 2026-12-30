import { render, screen } from '@testing-library/react';
import QuoteCard from '@/components/ui/QuoteCard';

test('formata o valor do orçamento em reais', () => {
    render(<QuoteCard title="Orçamento 01" date="29/12/2026" amount={1480.5} />);

    expect(screen.getByText(/R\$\s1\.480,50/)).toBeInTheDocument();
});
