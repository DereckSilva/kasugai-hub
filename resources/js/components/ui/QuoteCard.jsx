import StatusBadge from '@/components/ui/StatusBadge';

const currencyFormatter = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

export default function QuoteCard({ title, date, amount, description, status, children }) {
    return (
        <article className="rounded-xl border border-night-700 p-5">
            <header className="flex items-start justify-between gap-4">
                <div>
                    <h3 className="font-semibold text-night-text">{title}</h3>
                    <p className="text-sm text-night-muted">{date}</p>
                </div>
                {status && <StatusBadge status={status} />}
            </header>
            <p className="mt-2 text-3xl font-bold text-night-text">{currencyFormatter.format(amount)}</p>
            {description && <p className="mt-4 text-night-text">{description}</p>}
            {children && <div className="mt-4 flex flex-wrap gap-2">{children}</div>}
        </article>
    );
}
