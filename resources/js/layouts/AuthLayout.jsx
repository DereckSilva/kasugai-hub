import { Head, Link } from '@inertiajs/react';
import Logo from '@/components/ui/Logo';

function FeatureCard({ icon, title, description }) {
    return (
        <div className="flex gap-4 rounded-xl border border-brand-700 bg-brand-800 p-6">
            <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-brand-700 text-brand-200">
                {icon}
            </span>
            <div>
                <p className="font-semibold text-white">{title}</p>
                <p className="mt-1 text-sm text-brand-200">{description}</p>
            </div>
        </div>
    );
}

/**
 * Layout das telas de acesso (tema claro): painel azul à esquerda e formulário à direita.
 * No celular o painel some e o logo vai para o topo do formulário.
 */
export default function AuthLayout({ title, panel, switchArea, eyebrow, heading, description, children }) {
    return (
        <div className="min-h-screen bg-white text-ink lg:grid lg:grid-cols-[42%_1fr]">
            <Head title={title} />

            <aside className="hidden flex-col justify-between bg-brand-900 p-12 text-white lg:flex">
                <Logo />
                <div className="max-w-md">
                    <h1 className="text-5xl leading-tight font-bold tracking-tight">{panel.heading}</h1>
                    <p className="mt-6 text-lg text-brand-200">{panel.description}</p>
                    <div className="mt-10 space-y-3">
                        {panel.features.map((feature) => (
                            <FeatureCard key={feature.title} {...feature} />
                        ))}
                    </div>
                </div>
                <p className="text-sm text-brand-200">Kasugai Hub · Gestão de assistência técnica</p>
            </aside>

            <main className="flex min-h-screen flex-col px-6 py-8 sm:px-12">
                <div className="flex items-center justify-between gap-4 lg:justify-end">
                    <Logo className="text-ink lg:hidden" accentClassName="text-brand-600" />
                    {switchArea && (
                        <p className="text-sm text-ink-muted">
                            {switchArea.label}{' '}
                            <Link href={switchArea.href} className="font-semibold text-brand-600 hover:underline">
                                {switchArea.linkText}
                            </Link>
                        </p>
                    )}
                </div>

                <div className="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-12">
                    {eyebrow && <p className="text-sm font-semibold tracking-wide text-brand-600 uppercase">{eyebrow}</p>}
                    {heading && <h2 className="mt-2 text-4xl font-bold tracking-tight">{heading}</h2>}
                    {description && <p className="mt-3 text-ink-muted">{description}</p>}
                    <div className="mt-8">{children}</div>
                </div>
            </main>
        </div>
    );
}
