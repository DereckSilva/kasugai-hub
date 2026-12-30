import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import Input from '@/components/ui/Input';

test('alterna a senha entre oculta e visível', async () => {
    render(<Input label="Senha" type="password" />);
    const field = screen.getByLabelText('Senha');

    expect(field).toHaveAttribute('type', 'password');

    await userEvent.click(screen.getByRole('button', { name: 'Mostrar' }));
    expect(field).toHaveAttribute('type', 'text');

    await userEvent.click(screen.getByRole('button', { name: 'Ocultar' }));
    expect(field).toHaveAttribute('type', 'password');
});

test('marca o campo como inválido e liga a mensagem de erro a ele', () => {
    render(<Input label="CNPJ" error="CNPJ inválido." />);
    const field = screen.getByLabelText('CNPJ');

    expect(field).toHaveAttribute('aria-invalid', 'true');
    expect(field).toHaveAccessibleDescription('CNPJ inválido.');
});

test('não mostra o botão de senha em outros tipos de campo', () => {
    render(<Input label="CNPJ" />);

    expect(screen.queryByRole('button')).not.toBeInTheDocument();
});
