import { classNames } from '@/lib/classNames';

export default function Stepper({ current, total = 3 }) {
    return (
        <div className="flex items-center gap-3" aria-label={`Etapa ${current} de ${total}`}>
            <span className="text-sm font-semibold text-brand-600">
                Etapa {current} de {total}
            </span>
            <div className="flex gap-2" aria-hidden="true">
                {Array.from({ length: total }, (_, index) => (
                    <span
                        key={index}
                        className={classNames('h-1 w-6 rounded-full', index < current ? 'bg-brand-600' : 'bg-line-muted')}
                    />
                ))}
            </div>
        </div>
    );
}
