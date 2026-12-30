import { render, screen } from '@testing-library/react';
import Button from '@/components/ui/Button';

test('é um botão comum por padrão, sem enviar formulário', () => {
    render(<Button>Entrar</Button>);

    expect(screen.getByRole('button', { name: 'Entrar' })).toHaveAttribute('type', 'button');
});

test('vira link quando recebe href', () => {
    render(<Button href="/empresa/ordens/nova">Nova ordem</Button>);

    expect(screen.getByRole('link', { name: 'Nova ordem' })).toHaveAttribute('href', '/empresa/ordens/nova');
});
