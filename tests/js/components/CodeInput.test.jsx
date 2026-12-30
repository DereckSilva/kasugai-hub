import { fireEvent, render, screen } from '@testing-library/react';
import CodeInput from '@/components/ui/CodeInput';

test('envia só os dígitos, limitados ao tamanho do código', () => {
    const handleChange = jest.fn();
    render(<CodeInput value="" onChange={handleChange} />);

    fireEvent.change(screen.getByLabelText('Código de verificação'), { target: { value: '12a3-4567' } });

    expect(handleChange).toHaveBeenCalledWith('123456');
});
