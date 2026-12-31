import { Link, useForm } from '@inertiajs/react';
import { CheckIcon, ListIcon } from '@/components/icons';
import Button from '@/components/ui/Button';
import Input from '@/components/ui/Input';
import AuthLayout from '@/layouts/AuthLayout';
import { formatPhone } from '@/lib/masks';

const panel = {
    heading: 'Seu aparelho. Seu atendimento.',
    description: 'Acompanhe o andamento do reparo, consulte orçamentos e saiba quando retirar seu aparelho.',
    features: [
        { icon: <ListIcon />, title: 'Acompanhe suas ordens', description: 'Status e orçamentos sempre disponíveis.' },
        { icon: <CheckIcon />, title: 'Histórico de atendimento', description: 'Informações organizadas em um único lugar.' },
    ],
};

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
    });

    function submit(event) {
        event.preventDefault();
        post('/cliente/cadastro', {
            onFinish: () => setData((current) => ({ ...current, password: '', password_confirmation: '' })),
        });
    }

    return (
        <AuthLayout
            title="Cadastro do cliente"
            panel={panel}
            switchArea={{ label: 'É uma empresa?', linkText: 'Acesse aqui', href: '/' }}
            eyebrow="Área do cliente"
            heading="Crie sua conta"
            description="Cadastre-se para acompanhar suas ordens de serviço."
        >
            <form onSubmit={submit} className="space-y-6" noValidate>
                <Input
                    label="Nome"
                    name="name"
                    autoComplete="name"
                    placeholder="Digite seu nome"
                    value={data.name}
                    onChange={(event) => setData('name', event.target.value)}
                    error={errors.name}
                    autoFocus
                />

                <Input
                    label="Telefone / WhatsApp"
                    name="phone"
                    type="tel"
                    inputMode="numeric"
                    autoComplete="tel-national"
                    placeholder="(00) 00000-0000"
                    value={data.phone}
                    onChange={(event) => setData('phone', formatPhone(event.target.value))}
                    error={errors.phone}
                />

                <Input
                    label="E-mail"
                    name="email"
                    type="email"
                    autoComplete="email"
                    placeholder="voce@email.com"
                    value={data.email}
                    onChange={(event) => setData('email', event.target.value)}
                    error={errors.email}
                />

                <Input
                    label="Senha"
                    name="password"
                    type="password"
                    autoComplete="new-password"
                    placeholder="Digite sua senha"
                    value={data.password}
                    onChange={(event) => setData('password', event.target.value)}
                    error={errors.password}
                    hint="Use pelo menos 8 caracteres, com 1 letra maiúscula, 1 número e 1 símbolo."
                />

                <Input
                    label="Confirmar senha"
                    name="password_confirmation"
                    type="password"
                    autoComplete="new-password"
                    placeholder="Digite sua senha"
                    value={data.password_confirmation}
                    onChange={(event) => setData('password_confirmation', event.target.value)}
                    error={errors.password_confirmation}
                />

                <Button type="submit" size="lg" disabled={processing}>
                    Criar conta
                </Button>

                <p className="text-center text-sm text-ink-muted">
                    Já tem conta?{' '}
                    <Link href="/cliente/login" className="font-semibold text-brand-600 hover:underline">
                        Entrar
                    </Link>
                </p>
            </form>
        </AuthLayout>
    );
}
