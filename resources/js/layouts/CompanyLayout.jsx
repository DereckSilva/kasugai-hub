import Button from '@/components/ui/Button';
import AppShell from '@/layouts/AppShell';

/** Itens do menu da empresa. Os endereços acompanham as rotas que ainda serão criadas. */
const companyNavigation = [
    { key: 'orders', label: 'Ordens de serviço', href: '/empresa/ordens' },
    { key: 'new-order', label: 'Nova ordem', href: '/empresa/ordens/nova' },
    { key: 'notices', label: 'Avisos', href: '/empresa/avisos' },
    { key: 'settings', label: 'Configurações', href: '/empresa/configuracoes' },
];

export default function CompanyLayout({ title, breadcrumb, activeItem, company, user, children }) {
    return (
        <AppShell
            title={title}
            notificationsUrl="/empresa/notificacoes"
            breadcrumb={`Gestão de assistência / ${breadcrumb}`}
            topbarActions={
                <Button variant="secondary" href="/empresa/avisos">
                    Avisos
                </Button>
            }
            account={{ name: company.name, description: 'Espaço da empresa' }}
            navigation={companyNavigation}
            activeItem={activeItem}
            user={{ ...user, role: 'Empresa' }}
        >
            {children}
        </AppShell>
    );
}
