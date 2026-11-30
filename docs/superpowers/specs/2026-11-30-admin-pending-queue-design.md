# Painel do admin: fila de pendências

Data: 2026-11-30 · Tamanho: mudança pequena

## Intenção

Ao abrir o `/admin`, o administrador quer **ver rápido o que está esperando por ele**. Hoje o painel mostra 7 números que não levam a lugar nenhum e uma lista "Áreas de gestão" desatualizada (diz "Em breve" para Usuários e Configurações, que já existem).

## Objetivos

- No topo do painel, uma **fila única** com tudo que alguém do público mandou e está esperando resposta.
- Ver as pendências de qualquer página do admin, por **selos com números no menu lateral**.
- Deixar claro quando não há nada a fazer.

## Fora do escopo

- Aprovar e recusar direto do painel: a moderação continua nas telas que já existem.
- Gráficos, estatísticas de acesso e Google Analytics.
- Reorganizar o menu lateral em grupos.
- Empresas em rascunho: as 287 foram apagadas em 2026-11-30, e o painel não mostra rascunhos.

## Deve evitar

- Um número sempre alto que esconda as pendências novas.
- Aprovar sem ver o contexto.

## Abordagens consideradas

1. **Contadores clicáveis:** é simples, mas obriga a clicar para saber de quem é e sobre o quê.
2. **Fila com cada item e link para a tela de moderação** ← **escolhida**: mostra quem mandou, o quê e há quanto tempo, sem repetir a lógica de moderação.
3. **Fila com aprovar e recusar no painel:** repete a lógica e incentiva aprovar sem contexto, e o volume atual não justifica.

## Desenho

### Fila "Esperando você" (topo do painel)

Junta 5 tipos, **do mais antigo para o mais novo**, todos misturados:

| Tipo | Origem | Linha mostra |
|---|---|---|
| Reivindicação | `BusinessClaim` pendente | responsável + empresa (ou "empresa nova") |
| Avaliação | `BusinessReview` pendente | nota em estrelas + autor + empresa |
| Correção | `BusinessCorrection` pendente | empresa + começo da mensagem |
| Contato | `ContactMessage` novo | nome + assunto/começo da mensagem |
| Classificado | `Classified` em análise | título + autor |

Cada linha tem um ícone do tipo, o texto, o tempo de espera ("há 2 dias") e o link **Ver**.

```
Esperando você (3)
★  Avaliação 4★ de Maria — Pizzaria Kantinho          há 2 dias   Ver
⚑  Correção em Padaria Central: "o telefone mudou…"   há 1 dia    Ver
✉  Contato de João: "Horário errado no…"              há 5 horas  Ver
```

- **Ver** leva à lista de moderação daquele tipo, que já abre nos pendentes e com os mais antigos primeiro, com uma âncora na linha do item (`#claim-12`, `#review-34` etc.). Para isso, as listas ganham `id` nas linhas.
- A fila mostra no máximo **10 itens**. Se houver mais, aparece o link "e mais N". Os contadores por tipo, logo acima, levam a cada lista.
- **Quando a fila está vazia**, mostra o bloco "Tudo em dia ✓ Nenhuma pendência do público."

### Selos no menu lateral

Reivindicações, Avaliações, Correções, Contatos e Classificados mostram um selo com o número de pendentes quando ele é maior que 0. Com o menu recolhido, aparece um ponto no ícone. As contagens são calculadas uma vez por requisição e compartilhadas entre o painel e o menu.

### Ações Ver / Editar / Apagar com ícones (todo o admin)

Pedido do usuário: nas listas do admin, as ações **Ver**, **Editar** e **Apagar** deixam de ser links de texto e viram **botões com ícone**. Isso vale também para o **Ver** da fila.

- Um componente Blade `<x-admin.action-button>` com os tipos `view` (olho), `edit` (lápis) e `delete` (lixeira, vermelho). Recebe `href`, ou `action` + método para o apagar, que continua pedindo confirmação.
- É um botão quadrado só com ícone, com `title` e `aria-label` ("Ver", "Editar", "Apagar Nome da empresa") e estado de hover e foco visível.
- Onde entra: nas listas de empresas, categorias, eventos, páginas, usuários, contatos e classificados, e na fila do painel. Outras ações de moderação ("Publicar", "Aprovar", "Recusar", "Marcar respondida") **continuam com texto**, porque ícones ali seriam ambíguos.
- *Escolha minha:* botões grandes e isolados, como "Apagar empresa" na tela de edição e "Ver no guia", ganham o ícone **ao lado do texto**, sem perder o texto.

### Resto do painel

- **Sai** a lista "Áreas de gestão" e o selo "Controle total".
- **Entra** uma linha discreta de totais no rodapé: empresas publicadas, usuários, classificados ativos e eventos futuros. É informativa, sem destaque.

## Restrições

- Laravel + Blade + Tailwind, no mesmo visual do admin atual. Só usar classes Tailwind que já existem no CSS publicado ou fazer `npm run build` e enviar `public/build` (ver memória do deploy).
- Hospedagem compartilhada: tudo deve sair de consultas simples, sem fila de processamento ou cache externo.
- Testes de feature cobrindo a fila (ordem, limite, fila vazia), os selos e as âncoras.

## A cargo de quem implementar

- Ícones (reaproveitar os do menu lateral), o texto exato das linhas e a cor dos selos.
- Truncar as mensagens longas, em torno de 60 caracteres.
