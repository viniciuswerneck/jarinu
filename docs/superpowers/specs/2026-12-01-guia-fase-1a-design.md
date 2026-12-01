# Guia Fase 1A — Perfil confiável e acionável

> **Status:** aprovado para spec em 2026-12-01; implementação pendente.  
> **Roadmap pai:** `docs/superpowers/specs/2026-12-01-guia-superior-roadmap.md` (Fase 1, subfase 1A).

## Contexto

O Tem em Jarinu já tem guia público com perfis de empresas, importação OSM, reivindicação/aprovação admin, painel do dono e postagens. O roadmap "guia superior" define que a Fase 1 deve tornar perfil e busca muito melhores. Esta spec recorta a **Fase 1A**: tornar o perfil confiável e acionável, antes de busca avançada (1B) e descoberta espacial (1C).

Referências externas analisadas como inspiração do que não fazer igual: guias que escondem telefone, mostram contadores zerados, usam dado parado, ou vendem destaque sem utilidade. O Tem em Jarinu deve privilegiar dado confiável e ação útil.

## Objetivos

- Permitir que o dono publique **horário estruturado** e o visitante veja **Aberto agora / Fecha em X min / Abre às...**.
- Dar **ações rápidas no topo** do perfil: ligar, WhatsApp com mensagem pronta, como chegar, compartilhar/copiar link. Telefone sempre visível.
- Permitir que o dono envie **logo e fotos** do negócio, otimizadas para web.
- Manter compatibilidade com perfis antigos que só têm `opening_hours` em texto livre.
- Reduzir duplicados no cadastro: ao informar nome da empresa, mostrar possíveis empresas já existentes para reivindicar antes de criar novo cadastro.

## Não objetivos (nesta subfase)

- Busca tolerante a erro/acento, filtros avançados, ordenação (Fase 1B).
- Mapa do guia, "perto de você", "veja também" (Fase 1C).
- Painel de estatísticas do dono, resposta a avaliações, reivindicação por código WhatsApp (Fase 2).
- Verificação por WhatsApp/telefone, selo de procedência completo, confirmação rápida pelo morador (princípios do roadmap — entram em fases próprias; esta spec apenas não bloqueia).

## Decisões travadas

| Decisão | Escolha | Motivo |
|---|---|---|
| Formato de horário | JSON estruturado no próprio `businesses` (`opening_hours_structured`) | Simples de ler/gravar; cálculo em PHP adequado ao volume municipal; evita tabela extra por dia/intervalo. |
| Texto antigo | Manter `opening_hours` (texto) como fallback de exibição/migração suave | Não perder dados existentes; dono migra quando editar. |
| Feriados | Entram na 1A. Lista gerenciável no admin (`holidays`), usada no cálculo. | "Aberto agora" precisa ser confiável em feriados locais. |
| Fotos | 1 logo + galeria de até 8 fotos | Suficiente para perfil local sem complexidade excessiva. |
| Otimização de imagem | WebP + variantes responsivas no upload | Roadmap pede; melhora mobile/performance. |
| Dependência de imagem | Proposta: `intervention/image` (Laravel-friendly). Alternativa aceita: GD com serviço próprio. | API limpa; decisão final de implementação no plano, sem trocar o comportamento. |
| Como chegar | Preferir lat/lng quando houver; fallback busca por endereço em maps. | Usa dado já existente; funciona para perfis sem coordenadas. |
| Compartilhar | Web Share API com fallback copiar link. | Mobile-first, funciona em desktop. |
| Feriado sem horário especial | Tratado como fechado por padrão. | Simples e seguro; horário especial pode ser evolução futura. |

## Modelo de dados

### Businesses (alterações)

- `opening_hours` (text, nullable, existente): **fallback legado**. Continua sendo lido para exibição quando não houver estruturado.
- `opening_hours_structured` (json, nullable, novo): horário estruturado.
- `logo_path` (string, nullable, novo): caminho no disco `public`.

**Formato `opening_hours_structured` (v1):**

```json
{
  "timezone": "America/Sao_Paulo",
  "days": {
    "mon": [{"open": "08:00", "close": "18:00"}],
    "tue": [{"open": "08:00", "close": "12:00"}, {"open": "14:00", "close": "18:00"}],
    "wed": [],
    "thu": [{"open": "08:00", "close": "18:00"}],
    "fri": [{"open": "08:00", "close": "18:00"}],
    "sat": [{"open": "08:00", "close": "12:00"}],
    "sun": []
  }
}
```

Regras:
- Chaves de dia: `mon..sun`.
- Cada dia tem 0+ intervalos. Array vazio = fechado.
- `open`/`close` em `HH:MM` 24h. `close` > `open` no mesmo dia (sem cruzar meia-noite na v1; se necessário, registrar como limitação).
- JSON inválido ou ausente => sem status “Aberto agora”; usar fallback texto.

### Business images (novo)

Tabela `business_images`:
- `id`
- `business_id` FK cascade
- `path` (string) — arquivo principal otimizado (WebP)
- `variants` (json, nullable) — caminhos de variantes responsivas (ex.: thumb, medium, large)
- `alt_text` (string, nullable)
- `position` (unsigned int, default 0)
- timestamps

Limites: máximo 8 imagens por empresa. Logo é separado (`businesses.logo_path`) e não conta na galeria.

### Holidays (novo)

Tabela `holidays`:
- `id`
- `date` (date, unique) — data específica do feriado
- `name` (string)
- `is_recurring` (boolean, default false) — se true, aplica todo ano no mesmo mês/dia (v1 pode simplificar: armazenar ano e tratar recorrência na consulta; decisão de implementação no plano, desde que admin consiga cadastrar feriado anual).
- timestamps

Uso no cálculo: se a data local for feriado, o negócio é considerado fechado (v1), a menos que uma evolução futura adicione horário especial por feriado.

## Comportamento

### Cálculo de status de horário

Serviço dedicado (ex.: `BusinessHoursStatus`/`OpeningHoursEvaluator`) recebe negócio + `now` (Carbon, timezone `America/Sao_Paulo`) e retorna estado:
- `open` com label “Aberto agora” e detalhe “Fecha às 18:00” / “Fecha em 30 min”.
- `closing_soon` quando faltar <= 30 min para fechar (pode ser subtipo de open).
- `closed` com “Fechado” e próximo horário “Abre hoje às 14:00” / “Abre amanhã às 08:00” / “Abre segunda às 08:00”.
- `unknown` quando não há dado estruturado utilizável.

Regras:
- Feriado => fechado/unknown conforme política (v1: fechado com label “Fechado hoje (feriado: {nome})” se houver nome).
- Múltiplos intervalos no dia: avaliar o intervalo atual; se entre intervalos, mostrar próximo “Abre hoje às...”.
- Sem cruzar meia-noite na v1.

### Perfil público (`guide.show`)

- Barra de ações no topo (abaixo do nome/hero ou bloco destacado): Ligar, WhatsApp, Como chegar, Compartilhar/Copiar link. Ícones claros, botões grandes no mobile.
- Telefone sempre visível (não esconder atrás de clique).
- Bloco de horário mostra status calculado + tabela/lista de dias/intervalos.
- Se só houver texto legado, mostrar texto legado sem badge “Aberto agora”.
- Galeria de fotos (quando houver) exibida no perfil; logo usada no hero/avatar/listagem.

### Listagem do guia (`guide.index`)

- Card pode mostrar badge simples “Aberto agora”/“Fechado” quando houver horário estruturado (cálculo por item; atenção a performance - limitar cálculo aos resultados da página).
- Logo (ou fallback ícone de categoria) no card.

### Painel do dono / admin

- Dono aprovado pode editar logo, galeria e horário estruturado (além dos campos atuais).
- Admin pode editar qualquer negócio (já pode) — incluir novos campos.
- Validação: máximo 8 fotos, tipos permitidos (jpg/png/webp), tamanho máximo definido, intervalos válidos, sem sobreposição absurda? (v1: validar formato e ordem básica; sobreposição pode ser rejeitada com erro claro).
- Remoção de foto/logo remove arquivo do storage.

## Segurança e privacidade

- Uploads validados por mime/tamanho/extensão; nomes gerados pelo servidor; nunca confiar em nome original para path.
- Sem execução de HTML injetado em campos de texto.
- URLs externas (site/instagram/facebook/como chegar) só `http/https`.
- Ações de escrita protegidas por policies existentes (dono aprovado/pivot ou admin).

## Migração / compatibilidade

- Migration adiciona colunas novas e tabelas novas; não remove `opening_hours`.
- Perfis existentes continuam exibindo texto legado.
- Sem backfill automático de texto livre para JSON (texto livre é ambíguo). Dono/admin pode preencher estruturado ao editar.

## Observabilidade / performance

- Cálculo de horário é puro em memória por negócio; na listagem paginada (12 itens) impacto é baixo.
- Variantes de imagem geradas no upload (job síncrono v1, aceitável para 1-9 arquivos; se pesar, mover para fila em evolução).

## Cadastro: prevenção de duplicados

No fluxo de cadastro de empresa (`businesses.register.create/store` e equivalente no painel onde aplicável):
- Ao preencher o nome (blur ou digitação com debounce), consultar empresas com nomes parecidos/publicados e exibir aviso não bloqueante: “Encontramos empresas com nome parecido. É uma delas?” com links para o perfil/reivindicação.
- A busca deve ser tolerante a variações simples (acento/maiúscula; similaridade básica). Não precisa ser perfeita na 1A, mas deve pegar casos óbvios.
- Não bloquear automaticamente o cadastro (pode haver nomes legítimos parecidos), mas deixar o aviso claro antes do envio.

## Critérios de aceite

- Dono aprovado consegue configurar logo, galeria (até 8), e horário estruturado por dia/intervalos.
- Perfil público mostra ações de topo, status de horário quando estruturado, e galeria/logo.
- Perfil com apenas texto legado continua mostrando texto, sem badge incorreto.
- Feriado cadastrado faz o status aparecer como fechado (v1).
- Admin consegue editar os mesmos campos.
- Validações impedem mais de 8 fotos e formatos inválidos.
- No cadastro de empresa, nomes parecidos já cadastrados são exibidos antes do envio, com caminho para reivindicação.
- Testes de feature cobrem cálculo de status, autorização, upload/remoção, fallback legado e aviso de duplicidade no cadastro.

## Fora de escopo / próximos

- 1B: busca tolerante a erro/acento, filtros aberto agora/bairro/nota, ordenação.
- 1C: mapa, perto de você, veja também.
- Horário cruzando meia-noite, horários especiais por feriado, múltiplos fusos — evolução futura se necessário.
- Moderação de fotos (se houver abuso) — admin já tem controle total; fila específica pode vir depois.
