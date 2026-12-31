import { Link, useForm } from '@inertiajs/react';
import { CheckIcon, ListIcon } from '@/components/icons';
import Alert from '@/components/ui/Alert';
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

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({ phone: '', password: '' });

    function submit(event) {
        event.preventDefault();
        post('/cliente/login', { onFinish: () => setData('password', '') });
    }

    return (
        <AuthLayout
            title="Login do cliente"
            panel={panel}
            switchArea={{ label: 'É uma empresa?', linkText: 'Acesse aqui', href: '/' }}
            eyebrow="Área do cliente"
            heading="Bem-vindo de volta"
            description="Entre para acompanhar suas ordens de serviço."
        >
            <form onSubmit={submit} className="space-y-6" noValidate>
                {errors.auth && <Alert tone="danger">{errors.auth}</Alert>}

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
                        <Link href="/cliente/esqueci-senha" className="text-sm font-semibold text-brand-600 hover:underline">
                            Esqueci minha senha
                        </Link>
                    </div>
                </div>

                <Button type="submit" size="lg" disabled={processing}>
                    Entrar
                </Button>

                <p className="text-center text-sm text-ink-muted">
                    Primeiro acesso?{' '}
                    <Link href="/cliente/primeiro-acesso" className="font-semibold text-brand-600 hover:underline">
                        Criar senha de acesso
                    </Link>
                </p>

                <p className="text-center text-sm text-ink-muted">
                    Não tem conta?{' '}
                    <Link href="/cliente/cadastro" className="font-semibold text-brand-600 hover:underline">
                        Criar conta
                    </Link>
                </p>
            </form>
        </AuthLayout>
    );
}
