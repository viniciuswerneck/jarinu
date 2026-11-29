# Portal de Jarinu — Foundation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Criar a base do Portal de Jarinu em Laravel + MySQL com autenticação, papéis (super admin e usuário), layout público profissional e painel administrativo com controle total.

**Architecture:** Monolito Laravel com Blade + Tailwind + Alpine.js. Laravel Breeze fornece autenticação Blade. Autorização por papel simples no modelo `User` (`role` enum/string) com gates/policies e middleware `admin`. Layout público e admin separados, ambos com aparência profissional e confiável.

**Tech Stack:** PHP 8.2+, Laravel 11, MySQL 8, Laravel Breeze (Blade), Tailwind CSS, Alpine.js, Pest (testes), Vite.

**Spec:** `docs/superpowers/specs/2026-11-29-portal-jarinu-design.md`

## Global Constraints

- Stack definida: **Laravel + MySQL** (não trocar).
- Primeira versão completa no produto final, mas este plano entrega apenas a **fundação**: projeto, auth, papéis, layouts e shell admin. Não implementar guia/OSM, classificados, eventos, história ou publicações de empresa neste plano.
- Contato futuro será externo (sem chat interno) — não criar infraestrutura de mensagens.
- Sem rede social (sem curtir/comentar/compartilhar/seguir).
- Visual deve transmitir confiança/profissionalismo, “aparência de empresa grande”; evitar aparência amadora.
- Deve existir conta de **super administrador (dono)** com controle total.
- Mesma conta pode ser pessoa física e gerenciar empresas no futuro; modelar papéis/permissões sem bloquear essa evolução (não forçar conta separada empresa/pessoa).

## Review Focus

- **Acesso admin sem role:** usuário autenticado comum acessando `/admin` deve receber 403 (ou redirect seguro), nunca ver painel.
- **Bootstrap do super admin:** ambiente novo deve conseguir criar/logar o super admin por seed/config documentada; sem isso o portal fica inoperável.
- **Credenciais/configuração:** `.env.example` deve conter todas as chaves necessárias para MySQL/app; falha clara se DB não configurado, sem segredo commitado.
- **Regressão visual mobile:** layout público/admin deve permanecer usável em viewport pequena (menu mobile funcional, sem overflow horizontal).
- **Evolução de papéis:** schema/código de autorização não deve assumir que usuário é apenas “pessoa” ou apenas “empresa”; usar capacidade/papel extensível.

## File Structure

### Criar
- `composer.json`, `artisan`, estrutura Laravel padrão — base do app.
- `.env.example` — configuração MySQL/app/session/mail mínima.
- `database/migrations/*_create_users_table.php` (ajuste) — inclui `role`, campos de perfil básicos.
- `database/seeders/DatabaseSeeder.php`, `database/seeders/AdminUserSeeder.php` — cria super admin.
- `app/Enums/UserRole.php` — papéis do sistema.
- `app/Http/Middleware/EnsureUserIsAdmin.php` — protege área admin.
- `app/Providers/AppServiceProvider.php` (ajuste) — gates/policies conforme necessário.
- `resources/views/layouts/public.blade.php` — layout público.
- `resources/views/layouts/admin.blade.php` — layout admin.
- `resources/views/components/public/*` — navbar, footer, container, card.
- `resources/views/components/admin/*` — sidebar/topbar.
- `resources/views/home.blade.php` — página inicial profissional.
- `resources/views/admin/dashboard.blade.php` — dashboard admin.
- `routes/web.php` — rotas públicas, auth e admin.
- `tests/Feature/Auth/*` — testes auth Breeze (ajustados).
- `tests/Feature/Admin/AdminAccessTest.php` — controle de acesso.
- `tests/Feature/Admin/AdminDashboardTest.php` — dashboard admin.
- `tests/Feature/HomePageTest.php` — home pública.

### Modificar
- `app/Models/User.php` — `role`, helpers `isAdmin()`, casts/fillable.
- `bootstrap/app.php` — alias de middleware admin.
- `resources/css/app.css`, `tailwind.config.js` — tokens visuais básicos.

### Responsabilidades
- `UserRole` é a fonte única de nomes de papéis.
- Middleware/gates controlam acesso; controllers não duplicam regra de admin.
- Layouts contêm chrome; páginas contêm conteúdo.

---

### Task 1: Criar projeto Laravel com Breeze Blade

**Files:**
- Create: estrutura Laravel padrão (`composer.json`, `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `tests/`, `vite.config.js`, `tailwind.config.js`, `package.json`)
- Modify: `.env.example`
- Test: `tests/Feature/ExampleTest.php` (ajustar/remover padrão conforme necessário)

**Interfaces:**
- Consumes: nenhum.
- Produces: app Laravel executável, Breeze Blade instalado, Pest configurado, comandos `php artisan test` e `npm run build` funcionais.

- [ ] **Step 1: Verificar pré-requisitos locais**

Run: `php -v && composer -V && node -v && npm -v`
Expected: versões instaladas; PHP 8.2+.

- [ ] **Step 2: Criar projeto Laravel 11 no diretório atual**

Run: `composer create-project laravel/laravel . "11.*"` (se o diretório não estiver vazio exceto `docs/`, usar diretório temporário e mover conteúdo, preservando `docs/`).
Expected: estrutura Laravel criada; `artisan` presente.

- [ ] **Step 3: Instalar Breeze com stack Blade e Pest**

Run: `composer require laravel/breeze --dev && php artisan breeze:install blade --pest && npm install`
Expected: rotas auth, views auth, testes Pest, Tailwind/Vite configurados.

- [ ] **Step 4: Configurar `.env.example` para MySQL**

Definir chaves/valores padrão seguros:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_jarinu
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_TIMEZONE=America/Sao_Paulo
```
Não commitar `.env`.

- [ ] **Step 5: Rodar build e testes base**

Run: `npm run build && php artisan test`
Expected: PASS (testes Breeze/default passando).

- [ ] **Step 6: Commit**

```bash
git init
git add .
git commit -m "chore: bootstrap laravel breeze foundation"
```

---

### Task 2: Modelar papéis de usuário e super admin

**Files:**
- Create: `app/Enums/UserRole.php`, `database/seeders/AdminUserSeeder.php`
- Modify: `app/Models/User.php`, `database/migrations/*_create_users_table.php`, `database/seeders/DatabaseSeeder.php`, `.env.example`
- Test: `tests/Feature/Admin/AdminUserRoleTest.php`

**Interfaces:**
- Consumes: modelo `User` e migrations padrão do Laravel.
- Produces: `App\Enums\UserRole` com `SUPER_ADMIN` e `USER`; `User::isAdmin(): bool`; coluna `users.role` default `user`; seed idempotente para super admin.

- [ ] **Step 1: Escrever teste falhando para role e helper**

```php
it('identifies super admin users', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $user = User::factory()->create(['role' => UserRole::USER]);

    expect($admin->isAdmin())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
});
```

- [ ] **Step 2: Rodar teste para ver falhar**

Run: `php artisan test --filter=AdminUserRoleTest`
Expected: FAIL (enum/coluna/helper ausentes).

- [ ] **Step 3: Implementar enum, migration e model**

Adicionar `app/Enums/UserRole.php`:
```php
enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case USER = 'user';
}
```
Na migration de users, adicionar `role` string default `user` (index opcional). Em `User`, incluir `role` em fillable/casts (`UserRole::class`) e método `isAdmin()` retornando `$this->role === UserRole::SUPER_ADMIN`.

- [ ] **Step 4: Implementar seed de super admin**

`AdminUserSeeder` deve criar/atualizar usuário pelo e-mail de `ADMIN_EMAIL` (default documentado no `.env.example`, ex.: `admin@portaljarinu.com.br`) com senha de `ADMIN_PASSWORD`, nome `Administrador`, role `SUPER_ADMIN`. Seed idempotente via `updateOrCreate`. Adicionar chaves em `.env.example`: `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=AdminUserRoleTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Enums/UserRole.php app/Models/User.php database/migrations database/seeders tests/Feature/Admin/AdminUserRoleTest.php .env.example
git commit -m "feat: add user roles and super admin seed"
```

---

### Task 3: Proteger área administrativa

**Files:**
- Create: `app/Http/Middleware/EnsureUserIsAdmin.php`
- Modify: `bootstrap/app.php`, `routes/web.php`
- Test: `tests/Feature/Admin/AdminAccessTest.php`

**Interfaces:**
- Consumes: `User::isAdmin()`.
- Produces: alias middleware `admin`; rota `/admin` protegida por `auth` + `admin`.

- [ ] **Step 1: Escrever testes de acesso falhando**

```php
it('redirects guests from admin dashboard', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('forbids non-admin users from admin dashboard', function () {
    $user = User::factory()->create(['role' => UserRole::USER]);
    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('allows super admin to access admin dashboard', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $this->actingAs($admin)->get('/admin')->assertOk();
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=AdminAccessTest`
Expected: FAIL (rota/middleware inexistente).

- [ ] **Step 3: Implementar middleware e registro**

`EnsureUserIsAdmin` deve abortar 403 quando usuário não autenticado como admin ou não `isAdmin()`. Registrar alias `admin` em `bootstrap/app.php`. Adicionar rota placeholder `/admin` protegida.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test --filter=AdminAccessTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Middleware/EnsureUserIsAdmin.php bootstrap/app.php routes/web.php tests/Feature/Admin/AdminAccessTest.php
git commit -m "feat: protect admin area with role middleware"
```

---

### Task 4: Layout público com aparência profissional

**Files:**
- Create: `resources/views/layouts/public.blade.php`, `resources/views/components/public/navbar.blade.php`, `resources/views/components/public/footer.blade.php`, `resources/views/home.blade.php`
- Modify: `resources/css/app.css`, `tailwind.config.js`, `routes/web.php`
- Test: `tests/Feature/HomePageTest.php`

**Interfaces:**
- Consumes: rotas nomeadas públicas; auth Breeze (`login`, `register`, `logout`).
- Produces: layout público reutilizável; home em `/` com navegação principal (Início, Guia, Agenda, Classificados, História, Entrar/Cadastrar) e visual profissional/responsivo.

- [ ] **Step 1: Escrever teste falhando da home**

```php
it('renders the public home page', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Portal de Jarinu');
    $response->assertSee('Guia');
    $response->assertSee('Agenda');
    $response->assertSee('Classificados');
    $response->assertSee('História');
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=HomePageTest`
Expected: FAIL.

- [ ] **Step 3: Implementar layout público e home**

Criar layout com navbar responsiva (Alpine para menu mobile), footer, container, tipografia e espaçamento consistentes. Visual limpo, confiável, com cara de produto grande: bom contraste, hierarquia clara, CTA discreto, sem aparência amadora. Home deve ter hero com busca placeholder “O que você procura em Jarinu?” e seções placeholder para próximos eventos/classificados/guia (conteúdo estático por enquanto).

- [ ] **Step 4: Rodar teste e build**

Run: `php artisan test --filter=HomePageTest && npm run build`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views/layouts/public.blade.php resources/views/components/public resources/views/home.blade.php resources/css/app.css tailwind.config.js routes/web.php tests/Feature/HomePageTest.php
git commit -m "feat: add professional public layout and home page"
```

---

### Task 5: Layout e dashboard do painel admin

**Files:**
- Create: `resources/views/layouts/admin.blade.php`, `resources/views/components/admin/sidebar.blade.php`, `resources/views/components/admin/topbar.blade.php`, `resources/views/admin/dashboard.blade.php`, `app/Http/Controllers/Admin/DashboardController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Admin/AdminDashboardTest.php`

**Interfaces:**
- Consumes: middleware `auth`, `admin`; `User::isAdmin()`.
- Produces: `/admin` renderiza dashboard com navegação para áreas futuras (Guia, Empresas, Classificados, Agenda, História, Usuários, Configurações) como placeholders/links desabilitados ou rotas futuras nomeadas com cuidado.

- [ ] **Step 1: Escrever teste falhando do dashboard**

```php
it('shows admin dashboard for super admin', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $response = $this->actingAs($admin)->get('/admin');

    $response->assertOk();
    $response->assertSee('Painel Administrativo');
    $response->assertSee('Usuários');
    $response->assertSee('Classificados');
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=AdminDashboardTest`
Expected: FAIL.

- [ ] **Step 3: Implementar layout admin e controller**

Layout admin com sidebar responsiva, topbar, área de conteúdo. Visual profissional, consistente com o público. Dashboard com cards de resumo (contagens zeradas por enquanto) e lista de áreas de controle total. Controller retorna view com dados mínimos.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test --filter=AdminDashboardTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/Admin/DashboardController.php resources/views/layouts/admin.blade.php resources/views/components/admin resources/views/admin/dashboard.blade.php routes/web.php tests/Feature/Admin/AdminDashboardTest.php
git commit -m "feat: add admin layout and dashboard shell"
```

---

### Task 6: Integrar auth Breeze ao layout público

**Files:**
- Modify: `resources/views/layouts/guest.blade.php` ou views auth Breeze, `resources/views/layouts/navigation.blade.php` (se usado), `resources/views/components/public/navbar.blade.php`, `routes/web.php`
- Test: `tests/Feature/Auth/AuthenticationTest.php` (existente), `tests/Feature/Auth/RegistrationTest.php` (existente)

**Interfaces:**
- Consumes: rotas e views geradas pelo Breeze.
- Produces: login/registro/esqueci senha com visual alinhado ao portal; usuário logado vê menu de conta; admin vê link para painel.

- [ ] **Step 1: Rodar testes de auth existentes**

Run: `php artisan test tests/Feature/Auth`
Expected: PASS antes das mudanças visuais.

- [ ] **Step 2: Adaptar views auth para o layout público**

Usar o layout público ou um layout de auth com mesma identidade visual. Garantir que formulários tenham labels, erros visíveis, foco e espaçamento adequado. Não alterar comportamento de autenticação.

- [ ] **Step 3: Adicionar navegação de conta**

Navbar mostra Entrar/Cadastrar para visitante; para autenticado, menu com nome, “Meu painel” (futuro) quando aplicável, “Administração” se `isAdmin()`, e Sair.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test tests/Feature/Auth && php artisan test --filter=HomePageTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views routes/web.php tests/Feature/Auth
git commit -m "feat: align breeze auth with public portal layout"
```

---

### Task 7: Qualidade, documentação e verificação final

**Files:**
- Create: `README.md` (substituir padrão Laravel com setup do projeto)
- Modify: `.env.example` (se faltar algo), `docs/superpowers/plans/2026-11-29-portal-jarinu-foundation-plan.md` (checklist apenas ao executar)
- Test: suíte completa

**Interfaces:**
- Consumes: todos os artefatos anteriores.
- Produces: projeto documentado e verificado; setup local reproduzível.

- [ ] **Step 1: Escrever/atualizar README com setup**

Incluir: requisitos (PHP 8.2+, Composer, Node, MySQL), instalação, copiar `.env`, configurar DB, `php artisan key:generate`, `migrate --seed`, `npm install`, `npm run dev/build`, `php artisan test`, credenciais seed admin via env. Incluir nota sobre OSM/ODbL para planos futuros.

- [ ] **Step 2: Rodar suíte completa e build**

Run: `php artisan test && npm run build`
Expected: PASS / build ok.

- [ ] **Step 3: Rodar Pint (se instalado) ou formatador padrão**

Run: `./vendor/bin/pint --test` (ou instalar/configurar se ausente)
Expected: sem violações, ou corrigir.

- [ ] **Step 4: Revisão manual rápida**

Verificar em navegador/local: home, login, registro, admin como super admin, admin como usuário comum retorna 403. Confirmar aparência profissional e responsiva.

- [ ] **Step 5: Commit**

```bash
git add README.md .env.example
git commit -m "docs: add portal setup and verify foundation"
```

---

## Notas para planos seguintes

- **Plano 2 — Guia & Empresas:** importação OSM, categorias, perfis de empresa, reivindicação com aprovação admin, publicações da empresa.
- **Plano 3 — Classificados:** CRUD de classificados pessoa física, upload de imagens, moderação, contato externo, expiração/renovação.
- **Plano 4 — Agenda & História:** eventos administráveis, páginas institucionais/história, SEO básico e polish.

## Self-Review Checklist (para o autor do plano)

- [ ] Spec coverage: foundation, auth, roles, super admin, layout profissional cobertos; áreas de conteúdo explicitamente adiadas para planos seguintes.
- [ ] Step scan: cada step tem ação e resultado verificável; sem “TBD”.
- [ ] Type consistency: `UserRole`, `isAdmin()`, middleware `admin`, rotas `/admin` consistentes.
- [ ] Review Focus: 5 riscos cobertos com testes ou verificação explícita.
- [ ] Proportion: plano detalha decisões/interfaces; não transcreve o app inteiro.