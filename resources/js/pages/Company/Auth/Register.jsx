import { Link, useForm } from '@inertiajs/react';
import { CheckIcon, ListIcon } from '@/components/icons';
import Button from '@/components/ui/Button';
import Input from '@/components/ui/Input';
import AuthLayout from '@/layouts/AuthLayout';
import { formatCnpj } from '@/lib/masks';

const panel = {
    heading: 'Sua assistência, em um só lugar.',
    description: 'Organize ordens, orçamentos e acompanhe cada reparo da sua empresa.',
    features: [
        { icon: <ListIcon />, title: 'Ordens de serviço', description: 'Gerencie todo o fluxo de atendimento.' },
        { icon: <CheckIcon />, title: 'Histórico de atendimento', description: 'Informações organizadas em um único lugar.' },
    ],
};

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        cnpj: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    function submit(event) {
        event.preventDefault();
        post('/empresa/cadastro', {
            onFinish: () => setData((current) => ({ ...current, password: '', password_confirmation: '' })),
        });
    }

    return (
        <AuthLayout
            title="Cadastro da empresa"
            panel={panel}
            switchArea={{ label: 'É cliente?', linkText: 'Acesse aqui', href: '/cliente/login' }}
            eyebrow="Área da empresa"
            heading="Crie sua conta"
            description="Cadastre sua empresa para gerenciar os atendimentos."
        >
            <form onSubmit={submit} className="space-y-6" noValidate>
                <Input
                    label="Nome da empresa"
                    name="name"
                    autoComplete="organization"
                    placeholder="Ex.: TechCell Campinas"
                    value={data.name}
                    onChange={(event) => setData('name', event.target.value)}
                    error={errors.name}
                    autoFocus
                />

                <Input
                    label="CNPJ"
                    name="cnpj"
                    autoComplete="username"
                    placeholder="00.000.000/0000-00"
                    value={data.cnpj}
                    onChange={(event) => setData('cnpj', formatCnpj(event.target.value))}
                    error={errors.cnpj}
                />

                <Input
                    label="E-mail"
                    name="email"
                    type="email"
                    autoComplete="email"
                    placeholder="contato@suaempresa.com.br"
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
                    <Link href="/" className="font-semibold text-brand-600 hover:underline">
                        Entrar
                    </Link>
                </p>
            </form>
        </AuthLayout>
    );
}
