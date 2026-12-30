import { classNames } from '@/lib/classNames';

export default function Logo({ className, accentClassName = 'text-brand-300' }) {
    return (
        <span className={classNames('inline-flex items-center gap-3 font-bold tracking-tight', className)}>
            <span className="inline-flex size-9 items-center justify-center rounded-lg bg-brand-500 text-xl text-white">
                K
            </span>
            <span className="text-2xl">
                kasugai<span className={accentClassName}>hub</span>
            </span>
        </span>
    );
}
