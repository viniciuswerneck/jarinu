# Roadmap: guia superior do Tem em Jarinu

> Status: em andamento (iniciado 2026-12-01). Cada fase vira spec + plano próprios no fluxo superpowers antes de implementar.
>
> - [x] **Fase 1A — Perfil confiável e acionável:** implementada em 2026-12-01 (spec: `docs/superpowers/specs/2026-12-01-guia-fase-1a-design.md`, plano: `docs/superpowers/plans/2026-12-01-guia-fase-1a-plan.md`). Subfases seguintes: 1B Busca, 1C Descoberta.
> - [ ] Fase 2, 3, 4 e base técnica transversal: pendentes.

## Contexto

Referências analisadas apenas como inspiração do que **não** fazer igual:

- **centrocomercialjundiai.com.br**: guia comercial focado em vender anúncio (planos R$ 147–297/mês, home rotativa com destaques, perfil com SEO/FAQ, botões de WhatsApp/ligar, sem mapa embutido, categoria errada no breadcrumb).
- **campolimpo.net.br** (perfil de empresa): selo "Não verificada", telefone escondido atrás de "ver telefone", horário com "Aberto agora", avaliações, "Sugerir correção", estatísticas públicas do perfil (quase todas zeradas), "Essa empresa é minha", locais próximos, lista enorme de categorias no rodapé.

Os dois são listas de anúncio com dado parado. O Tem em Jarinu deve ser **superior**, não igual: dado confiável, utilidade real para o morador e vínculo com a cidade (agenda, classificados, história, Prefeitura), que um guia genérico não tem.

Sobre o agetel.com.br: o site bloqueia acesso automatizado (desafio anti-bot) e a base é protegida; não será raspado. Só com autorização por escrito da Agetel.

## Princípio: confiança no dado acima de volume

- **Selo de procedência por dado**: verificado pelo dono / confirmado pela comunidade / fonte pública, e "atualizado há X dias" no perfil.
- **Confirmação rápida pelo morador**: "Este telefone funciona? Sim / Não"; dois "não" abrem correção na fila do admin (já existe).
- **Revisão periódica**: perfil sem atualização há 6 meses pede confirmação ao dono por e-mail.

## Fase 1: perfil e busca muito melhores

- **Horário estruturado** (por dia, intervalos) com "Aberto agora", "Fecha em 30 min" e feriados de Jarinu. Hoje `opening_hours` é texto livre.
- **Ações no topo do perfil**: ligar, WhatsApp com mensagem pronta, como chegar, compartilhar/copiar link. Telefone sempre visível.
- **Fotos e logo** enviados pelo dono, otimizados (WebP, tamanhos responsivos).
- **Busca de verdade**: tolerante a erro de digitação e acento, por serviço ("conserto de geladeira" → refrigeração), filtros "aberto agora", bairro e nota; ordenar por relevância, A–Z, recentes, mais bem avaliados.
- **Mapa do guia** por bairro, incluindo bairros rurais e condomínios.
- **"Perto de você"** pela localização do celular.
- **"Veja também"**: empresas relacionadas e próximas no fim do perfil.

## Fase 2: o dono quer estar aqui

- **Reivindicação em 1 minuto** com código por WhatsApp/telefone da empresa (em vez de anexar comprovante).
- **Painel do dono com estatísticas úteis** (cliques em WhatsApp, ligar, rota, site), visíveis só para ele, nunca contadores públicos zerados.
- **Ofertas e novidades com validade**, a partir das postagens existentes, na home e no perfil.
- **Responder avaliações** publicamente.
- **Corrigir ou remover meus dados** com fluxo e prazo claros (LGPD).
- CTA "É o dono? Atualize grátis" em perfis não reivindicados e "Indicar um comércio" para moradores (vai para a fila do admin).

## Fase 3: o que guia comercial nenhum tem

- **Perfil ligado à cidade**: a empresa aparece nos eventos da agenda em que participa e nos classificados.
- **Coleções curadas**: "Aberto domingo", "Delivery até o bairro X", "Para turistas", "Emergência 24h".
- **"Precisa de quê?"** para quem chegou a Jarinu: serviços da Prefeitura + comércio juntos (luz, água, lixo, mecânico, pet, escola).
- **Pedido de orçamento para vários prestadores** de uma vez, com resposta pelo WhatsApp.

## Fase 4: monetização sem sujar o produto

- **Destaque sempre marcado como patrocinado**, nunca acima da relevância numa busca específica.
- **Plano barato pensado para Jarinu**: recursos extras (mais fotos, ofertas, estatísticas completas), não "aparecer ou sumir". Pode ser grátis no começo para formar a base.

## Base técnica (todas as fases)

- SEO local: schema.org `LocalBusiness`, sitemap de empresas e categorias, páginas "categoria em Jarinu" com texto próprio.
- PWA rápido, meta PageSpeed 90+ no celular.
- **Dados novos**: CNPJ aberto da Receita Federal (só estabelecimentos ativos com nome fantasia; MEI/pessoa física fora ou como rascunho) cruzado com Overture Maps atualizado. Sempre: prévia (novos / completados / conflitos) → revisão do usuário → teste em banco local → backup → produção só com confirmação.

## Fora do escopo por enquanto

Imóveis, loja virtual com pagamento, cartão-presente e assistente de IA.
