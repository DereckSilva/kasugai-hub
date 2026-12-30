import { Link } from '@inertiajs/react';
import { classNames } from '@/lib/classNames';

const variants = {
    primary: 'bg-brand-600 text-white hover:bg-brand-500 disabled:hover:bg-brand-600',
    secondary:
        'border border-line bg-white text-ink hover:bg-brand-50 dark:border-night-700 dark:bg-transparent dark:text-night-text dark:hover:bg-night-750',
    danger: 'border border-line bg-white text-red-600 hover:bg-red-50 dark:border-night-700 dark:bg-transparent dark:text-status-danger dark:hover:bg-status-danger-bg',
};

const sizes = {
    md: 'px-4 py-2.5 text-sm',
    lg: 'w-full px-4 py-3.5 text-base',
};

export default function Button({ variant = 'primary', size = 'md', href, className, children, ...props }) {
    const classes = classNames(
        'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500',
        'disabled:cursor-not-allowed disabled:opacity-60',
        variants[variant],
        sizes[size],
        className,
    );

    if (href) {
        return (
            <Link href={href} className={classes} {...props}>
                {children}
            </Link>
        );
    }

    return (
        <button type="button" className={classes} {...props}>
            {children}
        </button>
    );
}
