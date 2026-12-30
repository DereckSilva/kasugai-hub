import { Link } from '@inertiajs/react';
import { classNames } from '@/lib/classNames';

const controlClasses =
    'inline-flex size-10 items-center justify-center rounded-lg border border-night-700 text-night-text hover:bg-night-750';

function PageControl({ href, label, children }) {
    if (!href) {
        return (
            <span aria-disabled="true" aria-label={label} className={classNames(controlClasses, 'opacity-40')}>
                {children}
            </span>
        );
    }

    return (
        <Link href={href} aria-label={label} className={controlClasses} preserveScroll>
            {children}
        </Link>
    );
}

/** Recebe os dados de um paginator do Laravel (from, to, total, current_page, last_page, prev/next_page_url). */
export default function Pagination({ paginator, itemLabel = 'ordens' }) {
    const { from, to, total, current_page: currentPage, last_page: lastPage } = paginator;

    return (
        <nav aria-label="Paginação" className="flex items-center justify-between gap-4 px-6 py-4">
            <p className="text-sm text-night-muted">
                {from ?? 0}–{to ?? 0} de {total} {itemLabel}
            </p>
            <div className="flex items-center gap-2 text-night-text">
                <PageControl href={paginator.prev_page_url} label="Página anterior">
                    ‹
                </PageControl>
                <span className="px-1 text-sm">
                    {currentPage} / {lastPage}
                </span>
                <PageControl href={paginator.next_page_url} label="Próxima página">
                    ›
                </PageControl>
            </div>
        </nav>
    );
}
