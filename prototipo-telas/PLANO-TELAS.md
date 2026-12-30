# Plano de implementação das telas (Inertia + React)

Base: os PNGs desta pasta. Este arquivo registra o que falta nos protótipos, como completar seguindo o padrão das telas existentes e as decisões já tomadas.

**Pré-requisito:** issue #41 (Inertia + React com o Vite), concluída em 30/12/2026.

## O que já foi aplicado (30/12/2026)

- **Inertia v3 + React 19:** root view `resources/views/app.blade.php`, middleware `HandleInertiaRequests` no grupo `web`, entrada `resources/js/app.jsx` e alias `@` para `resources/js`.
- **Tokens:** cores extraídas dos PNGs no `@theme` do `resources/css/app.css` (`brand-*`, `ink*`, `line*`, `night-*`, `status-*`) e fonte Inter. O tema escuro liga com `data-theme="dark"`.
- **Componentes base** (`resources/js/components/ui`): `Button`, `Input`, `CodeInput`, `Card`, `StatusBadge`, `Timeline`, `QuoteCard`, `Alert`, `EmptyState`, `Pagination`, `Stepper` e `Logo`.
- **Layouts** (`resources/js/layouts`): `AuthLayout`, `AppShell` (menu lateral e drawer no celular), `CompanyLayout` e `ClientLayout`.
- **Páginas separadas por área:** `resources/js/pages/Company/` e `resources/js/pages/Client/`, reaproveitando os mesmos componentes.
- **Testes do front:** Jest + React Testing Library em `tests/js/` (`npm test`, também no CI).
- **Login da empresa (#45, só a tela e a validação):** `GET /` (`login`) e `POST /empresa/login` (`company.login.store`), com `CompanyLoginRequest`: CNPJ com dígitos verificadores, numérico ou alfanumérico (`App\Rules\Cnpj`), e senha forte.
- **Login do cliente (#50, só a tela e a validação):** `GET /cliente/login` (`client.login`) e `POST /cliente/login` (`client.login.store`), com `ClientLoginRequest`: celular com DDD (11 dígitos) e senha forte.
- **Senha forte (#47):** `App\Rules\StrongPassword`, com pelo menos 8 caracteres, 1 letra maiúscula, 1 número e 1 símbolo, e uma mensagem para cada exigência que faltar.
- **Máscaras:** CNPJ e telefone formatados enquanto são digitados (`resources/js/lib/masks.js`).

## Decisões tomadas (29/12/2026)

1. **Aprovação do orçamento (#58, #59):** ao criar o orçamento, a empresa marca o campo **"Precisa de peça?"**. Quando o cliente aprova, a ordem vai direto para **Aguardando peça** (se marcado) ou para **Em reparo** (se não marcado).
   - Se for direto para Em reparo, o funcionário responsável (#57) precisa ser informado: pedir o campo no próprio formulário do orçamento quando "Precisa de peça?" estiver desmarcado, ou exigi-lo depois. **Confirmar com o Dereck antes de implementar.**
2. **Nome da empresa:** o cadastro (#43) tem também o campo **Nome da empresa**, exibido no menu lateral e para o cliente (ex.: "TechCell Campinas").
3. **Tema:** as telas de acesso continuam claras e as telas internas escuras, como nos protótipos.
4. **Dependências:** Inertia e React instalados (#41). Testes do front com Jest + React Testing Library.
5. **Acesso padrão:** `/` abre o login da empresa.
6. **Arquitetura do React:** as pastas atuais (`components/ui`, `layouts`, `lib`) são provisórias até o Dereck definir a arquitetura.
7. **Banco de dados:** PostgreSQL. A VM é a Terraform-Local #36 e a ligação com a aplicação é a #71, prioridade máxima.

## Telas que já existem (implementar como estão)

| PNG | Issue | Rota sugerida |
|---|---|---|
| `acesso-empresa.png` | #45 | `/` (feito: tela e validação) |
| `acesso-cliente.png` | #50 | `/cliente/login` (feito: tela e validação) |
| `acesso-recup.png` → `acesso-codigo.png` → `acesso-nova-senha.png` | #51, #47 | esqueci a senha do cliente (3 etapas) |
| `empresa-lista.png` (+ `lista-vazia`, `lista-erro`, `lista-muitos`) | #61, #63 | lista de ordens da empresa |
| `empresa-abertura.png` | #54, #55 | nova ordem |
| `empresa-detalhe.png`, `empresa-status.png` | #56, #57 | detalhe da ordem (empresa) |
| `empresa-orcamento.png` | #58 | novo orçamento |
| `empresa-avisos.png` | #60 | avisos |
| `empresa-prazos.png` | #68 | configurações |
| `cliente-lista.png` | #62 | minhas ordens |
| `cliente-detalhe.png`, `cliente-recusa.png`, `cliente-cancelamento.png`, `cliente-retirada.png` | #59, #62, #69, #68 | detalhe da ordem (cliente) |

## Telas que faltam (derivar das existentes)

1. **Cadastro da empresa (#43):** layout de `acesso-empresa` com os campos Nome da empresa, CNPJ, E-mail, Senha e Confirmar senha. Incluir a dica de senha forte da `acesso-nova-senha` e o link "Não tem conta? Criar conta" no login da empresa.
2. **Confirmação do e-mail da empresa (#44):** `acesso-codigo` com o texto "enviado para o seu e-mail", reenvio de código, e o lado esquerdo com o texto da empresa.
3. **Esqueci a senha da empresa (#46):** as mesmas 3 etapas do cliente. A etapa 1 pede o CNPJ e o código vai para o e-mail confirmado.
4. **Primeiro acesso do cliente (#48, #49):** etapa 1 igual a `acesso-recup`, com o título "Primeiro acesso" e o texto "Informe o telefone usado na assistência". Etapas 2 e 3 reaproveitam `acesso-codigo` e `acesso-nova-senha`. Até concluir, nenhuma tela de ordens fica acessível.
5. **Funcionário responsável (#57):** em `empresa-status`, ao escolher "Em reparo" no select, aparece o campo obrigatório "Funcionário responsável".
6. **Primeiro orçamento (#58):** botão "Criar orçamento" no card "Ações da ordem" quando o status for Em diagnóstico. Abre `empresa-orcamento` sem o card de histórico e com o checkbox "Precisa de peça?" (decisão 1).
7. **Estados da lista do cliente:** vazio ("Você ainda não tem ordens") e erro, iguais aos da lista da empresa.
8. **Logout (#12):** opção "Sair" no rodapé do menu lateral, junto do avatar, na empresa e no cliente.
9. **Status finais (Devolvido, Entregue, Cancelada aguardando retirada, Não retirado, Produto arquivado):** detalhe só de leitura, com um aviso no topo no estilo de `cliente-retirada` (prazo, ou "ordem encerrada"). Sem ações.

## Responsivo (#4, #52, #63)

- **Acesso:** o painel azul da esquerda some no celular e o logo vai para o topo do formulário.
- **Área interna:** o menu lateral vira um menu hambúrguer (drawer) com a barra superior fixa.
- **Lista da empresa:** a tabela vira uma lista de cards, no formato de `cliente-lista`.
- **Detalhe:** uma coluna só, com "Ações" ou "Gerenciar ordem" logo abaixo do título.
- **Nova ordem:** fotos e resumo vão para o fim do formulário. O upload aceita a câmera (`accept="image/*" capture`).

## Correções nos protótipos

- **Busca do cliente** (`cliente-lista`): o texto deve ser "Buscar por OS, empresa ou aparelho".
- **Referência à issue** (`acesso-nova-senha`): remover "Regra ilustrativa... issue #47" e mostrar só a regra.
- **Menu lateral** (`empresa-abertura`): só "Nova ordem" fica ativo, não "Ordens de serviço" junto.
- **Ordenação das listas:** por data de entrada, da mais recente para a mais antiga (`lista-muitos` mostra a #0110 fora de ordem).
- **Textos provisórios** ("Tipos e limite de tamanho definidos pelo sistema", "Ambiente de demonstração"): trocar pelos valores reais quando definidos (#55).

## Componentes base (criados em 30/12/2026)

Componentes reutilizados em todas as telas, em React:

- **Layouts:** `AuthLayout` (painel esquerdo e formulário, tema claro), `CompanyLayout` e `ClientLayout` (menu lateral e barra superior, tema escuro).
- **Componentes:** `Button` (primário, secundário, perigo), `Input` (com "Mostrar" para senha), `CodeInput`, `Card`, `StatusBadge` (uma cor por status da #53), `Timeline` (histórico), `QuoteCard`, `Alert` (aviso no topo), `EmptyState`, `Pagination`, `Stepper` ("Etapa X de 3").
- **Tokens:** extrair dos PNGs (cores, fontes, espaçamentos em múltiplos de 4 px) e registrar no `@theme` do Tailwind.

## Issues a atualizar

As issues #4, #5 e #6 ainda falam do projeto antigo (despesas, sino) e de Blade. Atualizar para a lista de telas deste arquivo e para React + Inertia.

## Pendências (ajustar depois)

1. **Autenticação de verdade (#45, #50):** hoje o `store` dos dois logins só valida e responde "O login ... ainda não está disponível". Falta o Service com o Repository, os models de empresa e cliente e os guards, o que depende do banco (#71).
2. **Rotas protegidas (#11):** os logins ficam fora do grupo `user.session` de propósito, porque esse middleware manda quem não está logado para o login. As telas internas entram no grupo quando existirem.
3. **Links sem tela ainda:** `/empresa/esqueci-senha` (#46), `/empresa/cadastro` (#43), `/cliente/esqueci-senha` (#51) e `/cliente/primeiro-acesso` (#48). Hoje respondem 404.
4. **Limite de tentativas de login (#10).**
5. **Logout (#12):** o `AppShell` já mostra "Sair" quando recebe `logoutHref`; falta a rota.
6. **Idioma:** `APP_LOCALE=en`. As mensagens dos Form Requests e das regras estão em português, mas as regras padrão do Laravel ainda respondem em inglês. Trocar para `pt_BR` e publicar as traduções.
7. **Senha forte (#47):** a issue pede também 1 letra minúscula. A regra aplicada segue o combinado em 30/12 (maiúscula, número e símbolo); atualizar a issue ou a regra.
8. **Menu interno:** os links do `CompanyLayout` e do `ClientLayout` (`/empresa/ordens`, `/cliente/ordens` etc.) apontam para rotas que ainda não existem.
9. **Responsivo:** o drawer do menu e o painel do login no celular não foram conferidos no navegador.
10. **Funcionário responsável (#57):** continua aberta a decisão de onde informá-lo quando a aprovação leva direto a "Em reparo" (decisão 1).
11. **Rodapé "Ambiente de demonstração":** ficou fora das telas até haver o texto real (#55).
12. **Push:** as alterações de 29 e 30/12 estão commitadas na branch `desenvolvimento`, mas ainda não foram enviadas ao GitHub.
