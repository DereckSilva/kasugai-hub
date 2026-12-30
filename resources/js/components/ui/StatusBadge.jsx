import { classNames } from '@/lib/classNames';

/** Tom de cada status da ordem de serviço (issue #53) e do orçamento. */
const statusTones = {
    'Recebido': 'neutral',
    'Em diagnóstico': 'warning',
    'Aguardando aprovação do orçamento': 'warning',
    'Aguardando aprovação': 'warning',
    'Orçamento recusado': 'danger',
    'Recusado': 'danger',
    'Aprovado': 'success',
    'Aguardando peça': 'warning',
    'Em reparo': 'info',
    'Pronto para retirada': 'success',
    'Entregue': 'success',
    'Cancelada aguardando retirada': 'danger',
    'Devolvido': 'neutral',
    'Não retirado': 'danger',
    'Produto arquivado': 'neutral',
};

const toneClasses = {
    neutral: 'bg-status-neutral-bg text-status-neutral',
    info: 'bg-status-info-bg text-status-info',
    warning: 'bg-status-warning-bg text-status-warning',
    danger: 'bg-status-danger-bg text-status-danger',
    success: 'bg-status-success-bg text-status-success',
};

export default function StatusBadge({ status, className }) {
    const tone = statusTones[status] ?? 'neutral';

    return (
        <span
            className={classNames(
                'inline-flex items-center rounded-md px-3 py-1 text-sm font-semibold whitespace-nowrap',
                toneClasses[tone],
                className,
            )}
        >
            {status}
        </span>
    );
}
