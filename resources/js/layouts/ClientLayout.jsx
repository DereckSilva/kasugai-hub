import AppShell from '@/layouts/AppShell';

/** Itens do menu do cliente. Os endereços acompanham as rotas que ainda serão criadas. */
const clientNavigation = [{ key: 'orders', label: 'Minhas ordens', href: '/cliente/ordens' }];

export default function ClientLayout({ title, breadcrumb, activeItem = 'orders', user, children }) {
    return (
        <AppShell
            title={title}
            notificationsUrl="/cliente/notificacoes"
            breadcrumb={`Minha assistência / ${breadcrumb}`}
            account={{ name: user.name, description: 'Área do cliente' }}
            navigation={clientNavigation}
            activeItem={activeItem}
            user={{ ...user, role: 'Cliente' }}
        >
            {children}
        </AppShell>
    );
}
