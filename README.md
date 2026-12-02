# Tem em Jarinu

Portal digital da cidade de **Jarinu/SP**, pensado para ser útil no dia a dia do morador: guia de comércios e serviços, agenda, classificados, história da cidade e informações locais — com gestão de conteúdo pelo painel administrativo.

> **Status:** todos os módulos da primeira versão implementados (guia, empresas, classificados, agenda, história/páginas e home dinâmica). Pendente para o lançamento: verificação de e-mail, revisão dos textos legais e conteúdo oficial da história.

## Visão

Criar um portal confiável, profissional e fácil de usar, com cara de produto grande, onde moradores e empresas encontrem e publiquem informações relevantes da cidade.

## O que já está pronto

- **Contas e papéis**: autenticação com Laravel Breeze, conta **super administrador** e painel `/admin` protegido.
- **Guia de comércios e serviços** com importação do OpenStreetMap, busca e categorias.
- **Perfis de empresas** com reivindicação, aprovação pelo admin, edição pelo responsável e postagens.
- **Classificados** com fotos, moderação antes da publicação, expiração e renovação.
- **Agenda** de eventos cadastrada pelo admin, com exportação para calendário.
- **História e páginas institucionais** editáveis no painel (Markdown seguro).
- **Home dinâmica** com atalhos do guia, próximos eventos, classificados recentes, novidades do comércio e história.
- **Qualidade**: suíte de testes com Pest, Pint e build de produção com Vite.

## Pendências antes do lançamento

- Domínio próprio e e-mail com SPF/DKIM/DMARC (hoje o envio sai de `send@werneck.dev.br`, sem DKIM).
- Revisão jurídica dos Termos de uso e da Política de privacidade.
- Publicar na Hostinger seguindo "Publicação na Hostinger" abaixo (`deploy/hostinger.sh`).

## Stack

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2+, Laravel 11 |
| Banco de dados | MySQL |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Build | Vite, npm |
| Testes | Pest / PHPUnit |
| Qualidade | Laravel Pint |

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- MySQL

## Como rodar localmente

### 1. Clonar e instalar dependências

```bash
git clone https://github.com/viniciuswerneck/jarinu.git
cd jarinu
composer install
npm install
```

### 2. Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Edite o `.env` com as credenciais do seu MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tememjarinu
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Criar banco, migrar e semear

Crie o banco `tememjarinu` no MySQL e depois execute:

```bash
php artisan migrate --seed
php artisan storage:link
```

O `storage:link` publica as fotos enviadas (classificados) em `public/storage`. Para elas aparecerem, o `APP_URL` do `.env` precisa ter a mesma porta usada no navegador (ex.: `APP_URL=http://localhost:8000` com `php artisan serve`).

### 3.1 Conteúdo real da cidade

O `migrate --seed` já roda o `PrefeituraContentSeeder`, que cria:

- **História**: três páginas escritas a partir dos dados públicos da Prefeitura e do IBGE (origem, emancipação e números, lugares para conhecer), com as fontes citadas.
- **Serviços da Prefeitura** (`/pagina/servicos`, no menu): emergências, atendimento e links para os serviços on-line oficiais, com aviso de que o portal não é o site oficial.
- **Guia**: 56 estabelecimentos de gastronomia, lazer e hospedagem listados na seção de Turismo da Prefeitura (`database/data/prefeitura-turismo.php`), como perfis não reivindicados com a fonte indicada no perfil.

Pode rodar de novo (`php artisan db:seed --class=PrefeituraContentSeeder`) para atualizar: não duplica e não sobrescreve perfis já reivindicados.

### 3.2 (Opcional) Dados fictícios de demonstração

Para ver o portal "cheio" no ambiente local:

```bash
php artisan db:seed --class=DemoSeeder
```

Somente para desenvolvimento local. Cria 28 empresas fictícias publicadas em vários bairros e categorias, 7 delas já reivindicadas e com postagens, além de reivindicações e cadastros pendentes para testar a moderação no admin. Também cria 14 classificados com fotos ilustrativas (10 publicados, 2 em análise, 1 recusado e 1 encerrado), 10 eventos na agenda (8 próximos, 2 já realizados) e modelos de "Sobre", "Termos de uso" e "Política de privacidade" para revisão. Os usuários de exemplo usam e-mails `@exemplo.com` (`ana@`, `carlos@`, `mariana@`, `juliana@`, `roberto@`, `pedro@`, `fernanda@`, `lucas@`) com a senha `password`. Pode rodar mais de uma vez sem duplicar; o seeder se recusa a rodar em produção.

### 4. Iniciar a aplicação

Em um terminal:

```bash
npm run dev
```

Em outro terminal:

```bash
php artisan serve
```

Acesse: [http://localhost:8000](http://localhost:8000)

## Super administrador

O seeder cria/atualiza a conta de super administrador com base nas variáveis do `.env`:

```env
ADMIN_NAME=Administrador
ADMIN_EMAIL=admin@tememjarinu.com.br
ADMIN_PASSWORD=
```

> **Importante:** defina `ADMIN_PASSWORD` com uma senha forte e única **antes** de executar `php artisan migrate --seed`.  
> O seeder falha intencionalmente se `ADMIN_PASSWORD` estiver ausente ou vazio, evitando criação de conta administrativa com credencial padrão conhecida.

A conta recebe o papel `super_admin` e tem controle total do portal.

## Comandos úteis

```bash
# Testes
php artisan test

# Estilo PHP (Pint)
./vendor/bin/pint --test

# Build de produção
npm run build

# Limpar caches
php artisan optimize:clear

# Importar comércios/serviços do OpenStreetMap (guia)
php artisan osm:import-businesses
php artisan osm:import-businesses --lat=-23.1013 --lon=-46.7286 --radius=5000

# Importar comércios/serviços do Overture Maps (guia)
php artisan overture:import-businesses
```

## Importação OSM do guia

O guia pode ser populado com dados iniciais do OpenStreetMap via Overpass API. O comando é idempotente: reimportações atualizam registros existentes pela chave `osm_type + osm_id`, sem duplicar. Empresas já **reivindicadas** são preservadas: a importação não sobrescreve dados editados pelo responsável.

Configurações padrão em `config/osm.php` (ou variáveis de ambiente):

```env
OSM_OVERPASS_ENDPOINT=https://overpass-api.de/api/interpreter
OSM_OVERPASS_TIMEOUT=30
OSM_JARINU_LAT=-23.1013
OSM_JARINU_LON=-46.7286
OSM_JARINU_RADIUS=5000
```

## Importação Overture Maps do guia

O [Overture Maps](https://overturemaps.org) reúne dados abertos de lugares (Meta, Microsoft, Foursquare e outros) e cobre bem mais comércios de Jarinu que o OpenStreetMap. Os lugares de Jarinu ficam versionados em `database/data/overture/jarinu-places.json`, e o comando importa a partir dele:

```bash
php artisan overture:import-businesses
```

- Lugares que não são comércio ou serviço (igrejas, órgãos públicos, praças, escolas públicas...) ficam de fora.
- Quem já está no guia com o mesmo nome (sem diferenciar acento e maiúsculas) não é duplicado.
- Lugares com confiança alta (≥ 0,5) são publicados; os demais entram como **rascunho** para o admin revisar.
- É idempotente: reimportar não duplica nem sobrescreve perfis já importados, editados ou reivindicados.
- O perfil mostra a fonte ("Dados públicos do Overture Maps") até ser reivindicado.

Para atualizar os dados, instale o [DuckDB](https://duckdb.org), troque a versão do release em `database/data/overture/export-jarinu.sql` e rode:

```bash
duckdb -c ".read database/data/overture/export-jarinu.sql"
php artisan overture:import-businesses
```

Licença dos dados: CDLA-Permissive-2.0 na maior parte (algumas fontes em Apache-2.0 ou CC0), o que permite guardar e exibir os dados.

## E-mail e fila

Os avisos ao admin (avaliação nova, dados reportados como errados) saem por e-mail, pela fila (`QUEUE_CONNECTION=database`). O envio usa a conta da Hostinger configurada no `.env` (`MAIL_*`; a senha vai em `MAIL_PASSWORD`).

Sem um worker processando a fila, os e-mails ficam parados na tabela `jobs` (o site continua funcionando). Localmente, `composer run dev` já sobe o worker; ou rode:

```bash
php artisan queue:work --tries=3
```

Em produção (Hostinger compartilhada) não há worker rodando o tempo todo. O agendador do Laravel (`routes/console.php`) roda `queue:work --stop-when-empty` a cada minuto; basta **um** cron no hPanel (Avançado → Cron Jobs), a cada minuto:

```bash
cd /home/USUARIO/caminho-do-projeto && php artisan schedule:run >> /dev/null 2>&1
```

Os e-mails saem com até ~1 minuto de atraso. Envios que falham três vezes vão para `failed_jobs` (`php artisan queue:retry all` reenvia).

## Publicação na Hostinger (hospedagem compartilhada)

Na Hostinger o domínio aponta para `~/domains/SEU_DOMINIO/public_html`. Só a pasta `public/` do Laravel pode ficar acessível pela web, então o projeto fica **ao lado** e `public_html` vira um link para `public/`:

```
~/domains/SEU_DOMINIO/
├── tem-em-jarinu/        ← o projeto (git clone ou upload)
│   └── public/
└── public_html  →  tem-em-jarinu/public   (link criado pelo script)
```

**No seu computador** (a Hostinger compartilhada não tem Node):

```bash
npm run build          # gera public/build — envie essa pasta junto com o projeto
```

**No servidor, pelo SSH** (hPanel → Avançado → Acesso SSH):

```bash
cd ~/domains/SEU_DOMINIO
git clone https://github.com/viniciuswerneck/jarinu.git tem-em-jarinu   # ou envie os arquivos
cd tem-em-jarinu
cp .env.example .env    # preencha: APP_ENV=production, APP_DEBUG=false, APP_URL=https://SEU_DOMINIO, DB_*, MAIL_*, ADMIN_*
php artisan key:generate
DOMAIN=SEU_DOMINIO bash deploy/hostinger.sh
```

O script confere o `.env`, instala as dependências, roda as migrations, cria o link das fotos, gera os caches e transforma `public_html` no link para `public/` (o conteúdo antigo é guardado como `public_html.antes-DATA`). Na primeira vez, siga também os passos que ele mostra no final: seed, importação do Overture, cron do `schedule:run` e SSL.

Para **atualizar** depois: `git pull`, envie o `public/build` novo e rode o script de novo.

**Sem SSH?** Envie o projeto inteiro para dentro de `public_html`: o `.htaccess` da raiz manda tudo para `public/` e bloqueia arquivos internos como o `.env`. Funciona, mas o link é mais seguro.

## Fluxo de empresas no guia

1. **Importadas do OSM** entram publicadas como "não reivindicado".
2. Um usuário logado pode **reivindicar** um perfil (`/guia/{slug}/reivindicar`) ou **cadastrar empresa nova** (`/guia/cadastrar-empresa`), enviando comprovação. Cadastros novos ficam como rascunho até a análise. Há limite de 5 envios por hora por usuário.
3. O admin aprova ou recusa em **Administração → Reivindicações**. Ao aprovar, o usuário vira responsável e o cadastro novo é publicado; ao recusar um cadastro novo, a empresa fica com status "recusada".
4. O responsável aprovado edita o perfil (horário estruturado, logo e galeria) e publica postagens em **Minhas empresas** (`/dashboard/businesses`).
5. O admin pode editar, publicar ou despublicar qualquer empresa em **Administração → Empresas** (`/admin/businesses`).
6. O admin gerencia feriados locais em **Administração → Feriados** (`/admin/holidays`), usados no cálculo de “Aberto agora”.

## Classificados

1. Usuário logado cria o anúncio em **Meus anúncios** (`/dashboard/classifieds`): título, categoria, descrição, preço (vazio = "A combinar"), bairro, WhatsApp e/ou telefone e até 5 fotos (JPG/PNG/WEBP, até 4 MB cada). Limite de 10 envios por hora.
2. Todo anúncio novo ou editado entra **em análise** e só aparece em `/classificados` depois de aprovado em **Administração → Classificados**. A recusa exige um motivo, que aparece para quem anunciou.
3. Publicado, o anúncio fica no ar por 30 dias. Nos últimos 7 dias (ou depois de expirar) pode ser renovado por mais 30. A pessoa pode marcá-lo como vendido ou excluí-lo a qualquer momento.
4. As categorias de classificados são gerenciadas em **Administração → Categorias → Classificados**.

## Agenda

- Eventos são cadastrados só pelo admin em **Administração → Agenda** (`/admin/events`): título, início/término, local, categoria, entrada, organizador/contato, link e imagem de capa. Podem ficar como rascunho e ser marcados como destaque.
- O público vê `/agenda` com os próximos eventos agrupados por mês (eventos em andamento continuam aparecendo até o término) e a aba de eventos anteriores. Cada evento tem link "Ver no mapa" (OpenStreetMap) e "Adicionar ao calendário" (arquivo `.ics`).
- Os tipos de evento ficam em **Administração → Categorias → Agenda**.

## Páginas (História e institucionais)

- Gerenciadas em **Administração → Páginas** (`/admin/pages`), em duas seções: **História** (`/historia` e `/historia/{slug}`) e **Institucional** (`/pagina/{slug}`, listadas automaticamente no rodapé quando publicadas).
- O conteúdo é escrito em Markdown. HTML digitado é removido e links `javascript:` são bloqueados, então o texto pode ser editado sem risco de XSS.
- Cada página tem resumo, ordem, imagem de capa opcional e pode ficar como rascunho.

## Estrutura inicial

```text
app/
  Enums/                # Papéis e enums do domínio
  Http/
    Controllers/Admin/  # Controllers do painel admin
    Middleware/         # Middleware de autorização/admin
  Models/               # Models Eloquent
resources/
  views/
    admin/              # Dashboard e shell admin
    auth/               # Telas Breeze alinhadas ao portal
    components/         # Componentes públicos/admin
    layouts/            # Layouts público e admin
    home.blade.php      # Home pública
routes/
  web.php               # Rotas públicas/admin
  auth.php              # Rotas de autenticação
tests/
  Feature/              # Testes de comportamento
```

## Rotas principais

| Rota | Descrição | Acesso |
|---|---|---|
| `/` | Home pública | Público |
| `/login` | Login | Público |
| `/register` | Cadastro | Público |
| `/dashboard` | Dashboard do usuário autenticado | Autenticado/verificado |
| `/admin` | Painel administrativo | `auth` + `admin` |

## Observações de produto

- O portal terá aparência profissional e confiável, como produto mantido por uma empresa grande.
- Conteúdos gerenciáveis serão administrados pelo painel (modelo CMS).
- O contato entre usuários/empresas será externo (WhatsApp/telefone/link), sem chat interno na primeira fase.
- Não haverá funcionalidades de rede social (curtir/comentar/compartilhar/seguir) na primeira fase.

## Fontes de dados e atribuição

Os comércios do guia vêm do **Overture Maps** (CDLA-Permissive-2.0) e da página de Turismo da **Prefeitura de Jarinu**; o rodapé e o perfil de cada comércio citam a fonte. O importador do OpenStreetMap continua disponível: se ele for usado, os dados ficam sob a **ODbL** e a atribuição "© colaboradores do OpenStreetMap" (<https://www.openstreetmap.org/copyright>) precisa voltar ao rodapé.

## Licença

Este projeto está em desenvolvimento. Defina a licença conforme a estratégia do produto antes da distribuição pública.