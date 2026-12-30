import { classNames } from '@/lib/classNames';

export default function Card({ title, actions, className, children }) {
    return (
        <section
            className={classNames(
                'rounded-xl border border-line bg-white p-6 dark:border-night-700 dark:bg-night-800',
                className,
            )}
        >
            {(title || actions) && (
                <header className="mb-4 flex items-center justify-between gap-4">
                    {title && <h2 className="text-lg font-semibold text-ink dark:text-night-text">{title}</h2>}
                    {actions}
                </header>
            )}
            {children}
        </section>
    );
}
