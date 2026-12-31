import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import SystemAlerts from '@/components/ui/SystemAlerts';

const notification = {
    id: 'a1',
    title: 'Conta criada',
    message: 'Bem-vindo ao Kasugai Hub, Maria! Seu cadastro foi concluído.',
    created_at: '2026-12-31T10:00:00+00:00',
};

test('não mostra nada sem alertas', () => {
    const { container } = render(<SystemAlerts notifications={[]} onDismiss={() => {}} />);

    expect(container).toBeEmptyDOMElement();
});

test('mostra o título e a mensagem de cada alerta', () => {
    render(<SystemAlerts notifications={[notification]} onDismiss={() => {}} />);

    expect(screen.getByText('Conta criada')).toBeInTheDocument();
    expect(screen.getByText(notification.message)).toBeInTheDocument();
});

test('avisa qual alerta foi dispensado', async () => {
    const onDismiss = jest.fn();
    render(<SystemAlerts notifications={[notification]} onDismiss={onDismiss} />);

    await userEvent.click(screen.getByRole('button', { name: 'Dispensar' }));

    expect(onDismiss).toHaveBeenCalledWith('a1');
});
