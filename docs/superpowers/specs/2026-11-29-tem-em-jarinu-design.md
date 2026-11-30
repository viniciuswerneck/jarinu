# Tem em Jarinu — Design

## Intenção e porquê

Criar o **Tem em Jarinu**, um site útil para o dia a dia de quem mora em Jarinu. A ideia é reunir em um só lugar o que hoje as pessoas procuram espalhado em grupos de WhatsApp, Instagram, Google e boca a boca: comércios e serviços da cidade, agenda de eventos, classificados e informações sobre a cidade.

O portal precisa nascer útil: o guia de comércios não pode começar vazio. O objetivo de produto é que “todo mundo na cidade acesse”, o que significa priorizar utilidade prática recorrente, não apenas conteúdo institucional.

## Objetivos

- Dar ao morador um lugar rápido para encontrar comércios e serviços de Jarinu.
- Permitir que empresas tenham uma página própria com informações e publicações.
- Permitir que pessoas físicas publiquem classificados de venda, no estilo jornal, com contato direto.
- Divulgar festas, eventos e programação da cidade.
- Apresentar a história de Jarinu em uma seção institucional/cultural.
- Lançar a primeira versão já com todas essas áreas funcionando.
- Transmitir confiança e profissionalismo: o portal deve ter aparência de produto mantido por uma empresa grande, com visual polido, consistente e confiável.

## Não objetivos

- Não criar um aplicativo móvel nativo na primeira versão; o portal será web e responsivo.
- Não criar chat/mensagens internas entre usuários na primeira versão. O contato será externo (WhatsApp, telefone, e-mail/link).
- Não criar uma rede social completa (curtir, comentar, compartilhar, seguir, feed algorítmico). As páginas de empresa terão perfil e publicações, mas sem interações sociais.
- Não depender de digitação manual para popular o guia inicial.

## Antiobjetivos

- Um portal bonito, mas vazio ou sem utilidade cotidiana.
- Um fluxo de anúncio tão complexo que moradores desistam de publicar.
- Uma primeira versão que tente abranger “tudo do Brasil” em vez de focar em Jarinu.
- Publicações sem moderação mínima, abrindo espaço para spam, fraude ou conteúdo inadequado.
- Aparência amadora, improvisada ou inconsistente, que passe a impressão de projeto pequeno/sem confiança.

## Restrições

- **Stack definida pelo usuário:** Laravel + MySQL.
- **Primeira versão completa:** guia, agenda, classificados, contas e páginas/anúncios de empresa entram no lançamento.
- **Bootstrap do guia:** importar dados iniciais de comércios de uma base de mapa, como OpenStreetMap, para não começar vazio.
- **Contato externo:** classificados e perfis exibem contato (WhatsApp/telefone/link/e-mail), sem mensagens internas.
- **Workspace atual:** `/home/vinicius/dev/www/jarinu`, vazio, sem repositório Git inicializado.

## Abordagens consideradas

### 1. Laravel monolito com Blade + Tailwind + Alpine (escolhida)

Um único projeto Laravel. Páginas renderizadas no servidor com Blade, estilo com Tailwind, interações pequenas com Alpine.js (menu mobile, abas, filtros simples, mostrar/ocultar campos).

**Prós:** simples de desenvolver, hospedar e manter; adequado para páginas de cadastro, listagem, detalhe e busca; menor custo operacional para um projeto em estágio inicial.  
**Contras:** interações mais ricas exigem disciplina para não virar JavaScript espalhado; atualizações parciais sem recarregar podem pedir Livewire ou JS pontual.

### 2. Laravel monolito com Livewire + Tailwind

Um único projeto Laravel, com Livewire para componentes dinâmicos.

**Prós:** bom para formulários, filtros e painéis com atualização parcial; mantém a stack PHP.  
**Contras:** mais uma camada de abstração; uso excessivo pode gerar complexidade desnecessária e dificuldade de depuração.

### 3. Laravel API + frontend separado (Vue/React/Inertia)

Laravel como backend/API e frontend separado.

**Prós:** maior liberdade para uma interface muito interativa ou futuro app móvel.  
**Contras:** complexidade prematura para o estágio atual: dois fluxos de build, mais configuração, mais deploy e mais tempo até lançar.

**Escolha:** abordagem 1, conforme decisão do usuário.

## Decisões já tomadas

Estas decisões vieram da conversa e devem ser tratadas como definidas:

- O produto é um portal para moradores de Jarinu, com público secundário de visitantes.
- Stack: Laravel + MySQL.
- Primeira versão inclui guia, agenda, classificados, história e contas.
- Guia de comércios começa com importação de dados de mapa (ex.: OpenStreetMap).
- Empresas têm perfil com nome, contato, endereço, horário e descrição.
- Empresas podem publicar postagens/anúncios no próprio perfil (promoções, novidades, avisos).
- Pessoas físicas podem publicar classificados de venda, estilo jornal, informando contato.
- Pessoas visualizam perfis/publicações e entram em contato externamente.
- Não há curtidas, comentários, compartilhamentos ou chat interno na primeira versão.
- **Conta (1A):** a mesma conta pode publicar classificados como pessoa física e também gerenciar uma ou mais empresas. Uma empresa pode ter mais de um responsável, se necessário.
- **Reivindicação de empresa:** perfis importados do OSM já aparecem publicamente no guia como “não reivindicado”. O responsável pode reivindicar enviando comprovação simples; o pedido fica pendente até aprovação do admin. Só após aprovação a empresa pode editar o perfil e publicar. Enquanto não reivindicado/pendente, ninguém de fora edita ou publica em nome da empresa. Empresa sem perfil no mapa pode solicitar cadastro novo.
- **Administração:** deve existir uma conta de super administrador (dono) com controle total sobre todo o portal e suas configurações. O admin pode editar qualquer conteúdo (anúncios de empresas, classificados, eventos, páginas), moderar/aprovar/recusar/remover publicações, banir/suspender usuários e alterar textos das páginas do site.
- **Gestão de conteúdo via painel (estilo CMS/WordPress):** conteúdos gerenciáveis do site entram pelo painel administrativo — páginas institucionais, história, agenda, textos, destaques e moderação de publicações.

## Proposta de produto (chamadas minhas, sujeitas a correção)

### Papéis

- **Visitante:** navega pelo portal, busca comércios, vê agenda, história, perfis e classificados.
- **Usuário autenticado:** uma mesma conta pode atuar como pessoa física e/ou responsável por empresa. Como pessoa física, publica e gerencia seus classificados. Como responsável de empresa, gerencia perfis de empresa vinculados.
- **Responsável de empresa:** reivindica/cria perfil da empresa, edita dados do perfil e publica postagens/anúncios após aprovação do vínculo.
- **Administrador (dono/super admin):** conta principal com controle total do portal — gerencia usuários, empresas, reivindicações, classificados, eventos, páginas, categorias, moderação, configurações e qualquer conteúdo do sistema. Pode haver outros admins com permissões menores no futuro, mas a primeira versão precisa garantir essa conta de controle total.

### Áreas do portal

| Área | Primeira versão | Observações |
|---|---|---|
| Guia | Busca e listagem de comércios/serviços | Seed inicial via OSM; categorias e bairro/cidade |
| Perfil da empresa | Página pública com dados e publicações | Empresa pode editar após cadastro/reivindicação |
| Classificados | Pessoa física cria anúncio de venda | Contato externo; moderação antes de publicar |
| Anúncios da empresa | Postagens no perfil da empresa | Promoções/novidades/avisos |
| Agenda | Eventos e festas | Admin publica inicialmente; pode abrir para empresas depois |
| História | Conteúdo institucional | Páginas gerenciadas pelo admin |
| Conta/Painel | Login, cadastro, meus anúncios, meu perfil | Simples, focado em publicação |

### Classificados (pessoa física)

Campos sugeridos:
- Título
- Categoria (ex.: Eletrônicos, Móveis, Veículos, Roupas, Outros — lista ajustável pelo admin)
- Descrição
- Preço (opcional, com opção “A combinar”)
- Fotos (limite inicial, ex.: até 5)
- Cidade/bairro (padrão Jarinu)
- Contato: WhatsApp e/ou telefone
- Status: rascunho, em análise, publicado, recusado, vendido/encerrado

Regras sugeridas:
- Cadastro obrigatório para publicar.
- Moderação antes da publicação (ou fila de denúncia pós-publicação; decisão final do builder com viés de segurança).
- Anúncio expira após período definido (ex.: 30 dias) com opção de renovar.

### Perfil e anúncios de empresa

Campos do perfil:
- Nome
- Categoria/segmento
- Descrição
- Endereço
- Bairro
- Telefone/WhatsApp
- E-mail (opcional)
- Site/redes sociais (opcional)
- Horário de funcionamento
- Foto/logo e capa (opcional)

Postagens da empresa:
- Título
- Texto
- Imagem opcional
- Tipo: promoção, novidade, aviso
- Data de publicação
- Status: rascunho, publicado, arquivado

Regras sugeridas (confirmadas):
- Perfis importados do OSM já aparecem publicamente no guia como “não reivindicado”.
- Empresa pode reivindicar perfil vindo do OSM ou solicitar cadastro de perfil novo se não existir.
- Reivindicação exige comprovação simples (ex.: CNPJ, telefone comercial, e-mail do negócio ou outro dado validável) e aprovação do admin antes de liberar edição/publicação.
- Enquanto não reivindicado ou com reivindicação pendente, ninguém de fora edita o perfil nem publica em nome da empresa.
- Postagens de empresa passam por moderação leve ou podem ser publicadas direto com canal de denúncia; decisão final na implementação.

### Agenda/Eventos

Campos sugeridos:
- Título
- Descrição
- Data/hora início e fim
- Local
- Categoria (festa, cultural, esportivo, comunitário, religioso, outro)
- Imagem opcional
- Organizador/contato opcional

Proposta: na primeira versão, eventos são cadastrados pelo administrador. Isso reduz risco de spam e mantém a agenda confiável.

### História de Jarinu

Seção com páginas gerenciadas pelo admin: origem, marcos históricos, fotos antigas, pontos culturais. Conteúdo estático/sem necessidade de publicação frequente.

## Modelo de dados (alto nível)

Entidades prováveis:
- `users`: conta, tipo/papel, dados básicos.
- `businesses`: perfil da empresa, origem OSM, status de reivindicação.
- `business_posts`: postagens/anúncios da empresa.
- `classifieds`: anúncios de pessoa física.
- `classified_images`: fotos dos classificados.
- `events`: agenda.
- `categories`: categorias para guia/classificados/eventos.
- `pages` ou conteúdo CMS simples: história e páginas institucionais.
- `reports/moderation_logs` (opcional, mas recomendado): denúncias e auditoria básica.

## Integração com OpenStreetMap

- Usar OSM como **fonte inicial de seed**, não como verdade permanente.
- Importar apenas dados relevantes para Jarinu e categorias úteis ao guia.
- Guardar metadados de origem (ex.: `osm_type`, `osm_id`) para evitar duplicidade em importações futuras.
- Exibir/registrar atribuição exigida pelo OpenStreetMap/ODbL conforme aplicável.
- Permitir que o admin corrija/complete dados após importação.

## UX e navegação (proposta)

Navegação principal:
- Início
- Guia
- Agenda
- Classificados
- História
- Entrar / Cadastrar

Página inicial:
- Busca principal: “O que você procura em Jarinu?”
- Atalhos por categoria (farmácia, mercado, restaurante, serviços, etc.)
- Próximos eventos
- Classificados recentes
- Empresas/postagens em destaque (opcional)

## Segurança e moderação

- Autenticação padrão Laravel (Breeze/Jetstream ou implementação equivalente; builder escolhe).
- Autorização por papéis.
- Validação de uploads (tipo, tamanho, quantidade).
- Moderação de classificados e denúncias.
- Proteção básica contra spam (rate limit, captcha/honeypot em formulários públicos).
- Escapar conteúdo renderizado para evitar XSS.

## O que fica para o builder decidir

- Pacote de autenticação Laravel (Breeze, Jetstream ou custom simples).
- Uso pontual de Livewire ou apenas Blade+Alpine no primeiro corte.
- Estratégia exata de importação OSM (comando Artisan, job, pacote, Overpass/Nominatim/extrato).
- Identidade visual detalhada (marca, paleta, tipografia, componentes), respeitando a direção definida: aparência profissional de produto mantido por uma empresa grande.
- Política exata de moderação (pré-aprovação vs. pós-publicação com denúncia).
- Limites de imagens, tamanho de upload e armazenamento (local/S3 compatível).
- Estrutura de categorias iniciais.
- SEO, sitemap, metadados e esquema de URLs.
- Estratégia de testes (feature/unit/browser) e ambiente de deploy.

## Critérios de sucesso da primeira versão

- Um morador consegue encontrar um comércio de Jarinu pelo guia sem o Tem em Jarinu estar vazio.
- Uma pessoa física consegue se cadastrar e publicar um classificado com contato.
- Uma empresa consegue ter perfil e publicar uma postagem/anúncio.
- Um visitante consegue ver agenda e história da cidade.
- O administrador consegue moderar conteúdo e manter informações básicas.