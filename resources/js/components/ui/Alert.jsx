import { classNames } from '@/lib/classNames';

const tones = {
    info: 'border-brand-100 bg-brand-50 text-[#254b9f] dark:border-night-600 dark:bg-night-600/40 dark:text-night-text',
    warning: 'border-line bg-white text-ink dark:border-[#646565] dark:bg-night-750 dark:text-night-text',
    danger: 'border-red-200 bg-red-50 text-red-700 dark:border-status-danger/40 dark:bg-status-danger-bg dark:text-night-text',
};

export default function Alert({ tone = 'info', title, actions, className, children }) {
    return (
        <div
            role={tone === 'danger' ? 'alert' : 'status'}
            className={classNames(
                'flex flex-col gap-3 rounded-xl border px-6 py-4 sm:flex-row sm:items-start sm:justify-between',
                tones[tone],
                className,
            )}
        >
            <div>
                {title && <p className="font-semibold">{title}</p>}
                {children && <div className={classNames(title && 'mt-1 opacity-80')}>{children}</div>}
            </div>
            {actions && <div className="flex shrink-0 gap-4 font-semibold">{actions}</div>}
        </div>
    );
}
