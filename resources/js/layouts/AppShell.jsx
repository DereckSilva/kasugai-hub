import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import Logo from '@/components/ui/Logo';
import SystemAlerts from '@/components/ui/SystemAlerts';
import { classNames } from '@/lib/classNames';

function initialsOf(name) {
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0].toUpperCase())
        .join('');
}

function Sidebar({ account, navigation, activeItem, user, onNavigate }) {
    return (
        <div className="flex h-full flex-col gap-6 bg-night-950 p-5">
            <Logo className="text-night-text" accentClassName="text-brand-400" />

            <div className="rounded-xl border border-night-700 px-4 py-3">
                <p className="font-semibold text-night-text">{account.name}</p>
                <p className="text-sm text-night-muted">{account.description}</p>
            </div>

            <nav className="flex flex-col gap-1">
                {navigation.map((item) => (
                    <Link
                        key={item.key}
                        href={item.href}
                        onClick={onNavigate}
                        aria-current={item.key === activeItem ? 'page' : undefined}
                        className={classNames(
                            'rounded-lg px-4 py-3 font-medium',
                            item.key === activeItem
                                ? 'bg-night-600 text-brand-400'
                                : 'text-night-muted hover:bg-night-800 hover:text-night-text',
                        )}
                    >
                        {item.label}
                    </Link>
                ))}
            </nav>

            <div className="mt-auto flex items-center gap-3">
                <span className="flex size-10 items-center justify-center rounded-full bg-night-600 text-sm font-bold text-brand-400">
                    {initialsOf(user.name)}
                </span>
                <div className="min-w-0 flex-1">
                    <p className="truncate text-night-text">{user.name}</p>
                    <p className="text-sm text-night-muted">{user.role}</p>
                </div>
                {user.logoutHref && (
                    <Link
                        href={user.logoutHref}
                        method="post"
                        as="button"
                        className="text-sm font-medium text-night-muted hover:text-night-text"
                    >
                        Sair
                    </Link>
                )}
            </div>
        </div>
    );
}

/**
 * Estrutura das áreas internas (tema escuro): menu lateral e barra superior.
 * No celular o menu lateral vira um drawer aberto pelo botão da barra superior.
 */
export default function AppShell({ title, breadcrumb, topbarActions, notificationsUrl, children, ...sidebarProps }) {
    const [isDrawerOpen, setIsDrawerOpen] = useState(false);
    const { notifications } = usePage().props;

    function dismissNotification(notificationId) {
        router.patch(`${notificationsUrl}/${notificationId}/lida`, {}, { preserveScroll: true });
    }

    return (
        <div data-theme="dark" className="min-h-screen bg-night-900 text-night-text lg:grid lg:grid-cols-[18rem_1fr]">
            <Head title={title} />
            <SystemAlerts notifications={notifications} onDismiss={dismissNotification} />

            <aside className="hidden border-r border-night-700 lg:block">
                <div className="sticky top-0 h-screen">
                    <Sidebar {...sidebarProps} />
                </div>
            </aside>

            {isDrawerOpen && (
                <div className="fixed inset-0 z-40 lg:hidden">
                    <button
                        type="button"
                        aria-label="Fechar menu"
                        className="absolute inset-0 bg-black/60"
                        onClick={() => setIsDrawerOpen(false)}
                    />
                    <aside className="relative h-full w-72 border-r border-night-700">
                        <Sidebar {...sidebarProps} onNavigate={() => setIsDrawerOpen(false)} />
                    </aside>
                </div>
            )}

            <div className="flex min-w-0 flex-col">
                <header className="sticky top-0 z-30 flex items-center gap-4 border-b border-night-700 bg-night-800 px-6 py-4 lg:px-10">
                    <button
                        type="button"
                        aria-label="Abrir menu"
                        aria-expanded={isDrawerOpen}
                        onClick={() => setIsDrawerOpen(true)}
                        className="rounded-lg border border-night-700 px-3 py-2 lg:hidden"
                    >
                        ☰
                    </button>
                    <p className="truncate text-night-muted">{breadcrumb}</p>
                    {topbarActions && <div className="ml-auto flex items-center gap-2">{topbarActions}</div>}
                </header>

                <main className="flex-1 px-6 py-8 lg:px-10">{children}</main>
            </div>
        </div>
    );
}
