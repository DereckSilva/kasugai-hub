import { render, screen } from '@testing-library/react';
import Stepper from '@/components/ui/Stepper';

test('destaca as etapas já alcançadas', () => {
    const { container } = render(<Stepper current={2} total={3} />);

    expect(screen.getByText('Etapa 2 de 3')).toBeInTheDocument();
    expect(container.querySelectorAll('.bg-brand-600')).toHaveLength(2);
    expect(container.querySelectorAll('.bg-line-muted')).toHaveLength(1);
});
