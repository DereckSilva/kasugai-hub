import { Link, useForm } from '@inertiajs/react';
import { CheckIcon, ListIcon } from '@/components/icons';
import Alert from '@/components/ui/Alert';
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

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({ cnpj: '', password: '' });

    function submit(event) {
        event.preventDefault();
        post('/empresa/login', { onFinish: () => setData('password', '') });
    }

    return (
        <AuthLayout
            title="Login da empresa"
            panel={panel}
            switchArea={{ label: 'É cliente?', linkText: 'Acesse aqui', href: '/cliente/login' }}
            eyebrow="Área da empresa"
            heading="Bem-vindo de volta"
            description="Acesse sua empresa para gerenciar os atendimentos."
        >
            <form onSubmit={submit} className="space-y-6" noValidate>
                {errors.auth && <Alert tone="danger">{errors.auth}</Alert>}

                <Input
                    label="CNPJ"
                    name="cnpj"
                    autoComplete="username"
                    placeholder="00.000.000/0000-00"
                    value={data.cnpj}
                    onChange={(event) => setData('cnpj', formatCnpj(event.target.value))}
                    error={errors.cnpj}
                    autoFocus
                />

                <div>
                    <Input
                        label="Senha"
                        name="password"
                        type="password"
                        autoComplete="current-password"
                        placeholder="Digite sua senha"
                        value={data.password}
                        onChange={(event) => setData('password', event.target.value)}
                        error={errors.password}
                    />
                    <div className="mt-3 text-right">
                        <Link href="/empresa/esqueci-senha" className="text-sm font-semibold text-brand-600 hover:underline">
                            Esqueci minha senha
                        </Link>
                    </div>
                </div>

                <Button type="submit" size="lg" disabled={processing}>
                    Entrar
                </Button>

                <p className="text-center text-sm text-ink-muted">
                    Não tem conta?{' '}
                    <Link href="/empresa/cadastro" className="font-semibold text-brand-600 hover:underline">
                        Criar conta
                    </Link>
                </p>
            </form>
        </AuthLayout>
    );
}
