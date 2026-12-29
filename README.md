# Kasugai Hub

Kasugai Hub é uma plataforma web que centraliza ordens de serviço, desenvolvida como parte de um laboratório DevOps.

O objetivo do projeto é praticar o ciclo completo de entrega de software, desde a alteração do código-fonte até a execução de uma nova versão da aplicação em Kubernetes, utilizando CI/CD e GitOps.

## O produto

A empresa registra a ordem de serviço e atualiza o andamento. O cliente acompanha, num só lugar, as ordens de todas as empresas que o atendem.

| Público | O que faz |
| --- | --- |
| Empresa | Abre as ordens, atualiza o status, anexa fotos e cria orçamentos. Vê só as ordens que criou. |
| Cliente | Acompanha as ordens de todas as empresas, aprova ou recusa orçamentos e pode cancelar a ordem. |

O primeiro segmento atendido é o de assistência técnica de celulares.

### Status da ordem

```mermaid
flowchart LR
    R[Recebido] --> D[Em diagnóstico] --> O[Aguardando aprovação do orçamento]
    O -->|recusado| X[Orçamento recusado] -->|novo orçamento| O
    O -->|aprovado| P[Aguardando peça] --> E[Em reparo]
    O -->|aprovado| E
    E --> PR[Pronto para retirada] --> EN[Entregue]
    PR -->|prazo vencido| NR[Não retirado]
    C[Cancelada, aguardando retirada] --> DV[Devolvido]
    C -->|prazo vencido| NR
    NR -->|5 avisos diários sem retirada| AR[Produto arquivado]
    NR --> DV
    NR --> EN
    AR --> DV
    AR --> EN
```

O cliente pode cancelar a ordem de **Recebido** até **Em reparo**. Os prazos de retirada (da ordem cancelada e da ordem pronta) são definidos por cada empresa. Os avisos ao cliente são enviados pelo WhatsApp.

## A aplicação

A aplicação é um monolito Laravel com a interface em React, integrada pelo Inertia.

| Tecnologia | Finalidade |
| --- | --- |
| Laravel | Lógica da aplicação e autenticação |
| Inertia e React | Interface web |
| Tailwind CSS | Estilos da interface |
| Redis | Sessões e filas |
| API do WhatsApp (Cloud API) | Códigos de acesso e avisos ao cliente |

## Arquitetura do laboratório

O laboratório é dividido em três repositórios, cada um com sua responsabilidade.

| Repositório | Responsabilidade |
| --- | --- |
| **kasugai-hub** | Código-fonte, testes, imagem Docker e pipeline do GitHub Actions. |
| [k8s-gitops](https://github.com/DereckSilva/k8s-gitops) | Manifests Kubernetes e versionamento do estado desejado do cluster. |
| [Terraform-Local](https://github.com/DereckSilva/Terraform-Local) | Provisionamento da infraestrutura, instalação do k3s e do Argo CD. |

## Fluxo de entrega

A cada atualização na branch `main`, o pipeline seguirá o fluxo abaixo.

```mermaid
flowchart TD
    A[Atualização na main] --> B[GitHub Actions]
    B --> C{Testes}
    C -->|Falha| D[Pipeline interrompido]
    C -->|Sucesso| E[Build da imagem Docker]
    E --> F[Publicação no Docker Hub]
    F --> G[Atualização do manifest no k8s-gitops]
    G --> H[Sincronização pelo Argo CD]
    H --> I[Nova versão no Kubernetes]
```

Com os testes aprovados, o GitHub Actions publica uma imagem versionada no Docker Hub e atualiza a referência da imagem no repositório GitOps. O Argo CD sincroniza o estado desejado e o Kubernetes baixa a nova imagem para executar a aplicação.

## Gerenciamento e fluxo de entrega

O planejamento do projeto inteiro (infraestrutura, GitOps e aplicação) fica num único quadro:

**[Kasugai Hub - quadro de entrega (GitHub Projects)](https://github.com/users/DereckSilva/projects/4/views/4)**

Cada tarefa é uma issue no repositório onde o trabalho acontece, com uma label de fase. A ordem de execução é definida pelas dependências **"blocked by"** de cada issue: uma tarefa só deve começar quando as issues que a bloqueiam estiverem fechadas.

```mermaid
flowchart LR
    subgraph TL["Terraform-Local"]
        A0["0 Pré-requisitos"] --> A1["1 Provider libvirt"] --> A2["2 Rede e discos"] --> A3["3 VMs"] --> A4["4 Cluster k3s"] --> A41["4.1 Redis"]
    end
    subgraph K8["k8s-gitops"]
        B5["5 Cluster: ArgoCD, storage, cert-manager"] --> B51["5.1 Vault com k8s auth"] --> B52["Banco e deploy da aplicação"] --> B6["6 CD com ArgoCD"]
    end
    subgraph APP["kasugai-hub"]
        C1["3 Base, Inertia + React e prototipagem"] --> C2["4 Cadastro e acesso"] --> C3["5 Ordens e orçamentos"] --> C4["6 WhatsApp e prazos"] --> C6["7 Testes, CI e CD"]
    end
    A4 --> B5
    C6 -->|"imagem no Docker Hub"| B52
```

| Repositório | Responsável por | Issues |
| --- | --- | --- |
| [Terraform-Local](https://github.com/DereckSilva/Terraform-Local) | VMs no KVM, cluster k3s e Redis | [ver issues](https://github.com/DereckSilva/Terraform-Local/issues?q=is%3Aissue) |
| [k8s-gitops](https://github.com/DereckSilva/k8s-gitops) | Manifests, ArgoCD, Vault e deploy | [ver issues](https://github.com/DereckSilva/k8s-gitops/issues?q=is%3Aissue) |
| [kasugai-hub](https://github.com/DereckSilva/kasugai-hub) | Aplicação Laravel + Inertia + React e pipeline de CI | [ver issues](https://github.com/DereckSilva/kasugai-hub/issues?q=is%3Aissue) |

## Status do projeto

Em fase inicial de desenvolvimento. A aplicação, o pipeline e sua integração com o laboratório serão implementados progressivamente.

As instruções de instalação e execução local serão adicionadas conforme a evolução do projeto.
