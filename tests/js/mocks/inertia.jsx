/**
 * O @inertiajs/react só é publicado como ESM e precisa do roteador do Inertia,
 * então os testes de componente usam esta versão simplificada.
 */
export function Link({ href, method, as, preserveScroll, children, ...props }) {
    return (
        <a href={href} data-method={method} {...props}>
            {children}
        </a>
    );
}

export function Head() {
    return null;
}
