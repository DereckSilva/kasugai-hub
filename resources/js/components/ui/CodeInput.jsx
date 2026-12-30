import { useId } from 'react';
import { classNames } from '@/lib/classNames';
import { fieldClasses } from '@/components/ui/Input';

export default function CodeInput({ label = 'Código de verificação', length = 6, value, onChange, error, id, ...props }) {
    const generatedId = useId();
    const inputId = id ?? generatedId;

    return (
        <div>
            <label htmlFor={inputId} className="mb-2 block text-sm font-medium text-ink dark:text-night-text">
                {label}
            </label>
            <input
                id={inputId}
                inputMode="numeric"
                autoComplete="one-time-code"
                maxLength={length}
                placeholder={'0'.repeat(length)}
                value={value}
                onChange={(event) => onChange?.(event.target.value.replace(/\D/g, '').slice(0, length))}
                aria-invalid={error ? true : undefined}
                className={classNames(fieldClasses, 'text-center text-2xl font-medium tracking-[0.75em]')}
                {...props}
            />
            {error && <p className="mt-2 text-sm text-red-600 dark:text-status-danger">{error}</p>}
        </div>
    );
}
