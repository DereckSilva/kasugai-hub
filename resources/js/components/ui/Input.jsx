import { useId, useState } from 'react';
import { classNames } from '@/lib/classNames';

export const fieldClasses = classNames(
    'w-full rounded-lg border px-4 py-3 text-base transition-colors outline-none',
    'border-line bg-white text-ink placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100',
    'dark:border-night-700 dark:bg-night-800 dark:text-night-text dark:placeholder:text-night-muted dark:focus:border-brand-400 dark:focus:ring-night-600',
    'aria-invalid:border-red-500 dark:aria-invalid:border-status-danger',
);

export default function Input({ label, error, hint, type = 'text', id, className, ...props }) {
    const generatedId = useId();
    const inputId = id ?? generatedId;
    const [isPasswordVisible, setIsPasswordVisible] = useState(false);
    const isPassword = type === 'password';

    return (
        <div className={className}>
            {label && (
                <label htmlFor={inputId} className="mb-2 block text-sm font-medium text-ink dark:text-night-text">
                    {label}
                </label>
            )}
            <div className="relative">
                <input
                    id={inputId}
                    type={isPassword && isPasswordVisible ? 'text' : type}
                    aria-invalid={error ? true : undefined}
                    aria-describedby={error || hint ? `${inputId}-help` : undefined}
                    className={classNames(fieldClasses, isPassword && 'pr-24')}
                    {...props}
                />
                {isPassword && (
                    <button
                        type="button"
                        onClick={() => setIsPasswordVisible((visible) => !visible)}
                        className="absolute inset-y-0 right-0 px-4 text-sm font-medium text-ink-muted hover:text-ink dark:text-night-muted dark:hover:text-night-text"
                    >
                        {isPasswordVisible ? 'Ocultar' : 'Mostrar'}
                    </button>
                )}
            </div>
            {(error || hint) && (
                <p
                    id={`${inputId}-help`}
                    className={classNames(
                        'mt-2 text-sm',
                        error ? 'text-red-600 dark:text-status-danger' : 'text-ink-muted dark:text-night-muted',
                    )}
                >
                    {error ?? hint}
                </p>
            )}
        </div>
    );
}
