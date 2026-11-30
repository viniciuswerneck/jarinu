# Guia & Empresas Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Entregar o módulo de Guia de comércios/serviços com seed inicial por OSM, perfis públicos de empresas, reivindicação com aprovação administrativa e publicações da empresa.

**Architecture:** Monolito Laravel com Blade + Tailwind + Alpine. Domínio dividido em `Category`, `Business`, `BusinessClaim` e `BusinessPost`. Importação OSM via comando Artisan idempotente (Overpass API) que cria/atualiza negócios com metadados de origem. Admin gerencia guia, reivindicações e moderação; empresa autenticada gerencia perfil/publicações após aprovação.

**Tech Stack:** PHP 8.2+, Laravel 11, MySQL, Blade, Tailwind CSS, Alpine.js, Pest, Laravel HTTP client.

**Spec:** `docs/superpowers/specs/2026-11-29-portal-jarinu-design.md`

## Global Constraints

- Stack definida: **Laravel + MySQL** (não trocar).
- Visual deve transmitir confiança/profissionalismo, “aparência de empresa grande”; evitar aparência amadora.
- Deve existir conta de **super administrador (dono)** com controle total.
- Mesma conta pode ser pessoa física e gerenciar empresas no futuro; modelar papéis/permissões sem bloquear essa evolução (não forçar conta separada empresa/pessoa).
- **Administração estilo CMS/painel:** conteúdos gerenciáveis entram pelo painel administrativo.
- Sem chat interno, sem rede social (sem curtir/comentar/compartilhar/seguir).
- Guia deve começar preenchido por importação de mapa (OSM) — não nascer vazio.
- Perfis importados do OSM já aparecem publicamente como “não reivindicado”; reivindicação exige comprovação simples e aprovação do admin antes de liberar edição/publicação.
- Empresa pode publicar postagens/anúncios no próprio perfil (promoções, novidades, avisos). Pessoas visualizam e entram em contato externamente.

## Review Focus

- **Duplicidade OSM:** reimportar a mesma área não deve criar negócios duplicados; chave natural por `osm_type + osm_id`.
- **Autorização de edição/publicação:** usuário comum ou empresa não aprovada não pode editar perfil/reivindicar/publicar em nome de empresa alheia; só admin ou responsável aprovado.
- **Perfil não reivindicado:** perfis importados aparecem publicamente, mas sem edição/publicação por terceiros e com sinalização clara de “não reivindicado”.
- **Reivindicação pendente:** enquanto pendente, solicitante não ganha capacidade de editar/publicar; admin aprova/recusa com registro.
- **Contato externo seguro:** links/tel/WhatsApp devem ser renderizados com escape e validação básica; sem execução de HTML injetado.

## File Structure

### Criar
- `app/Enums/BusinessClaimStatus.php` — `PENDING`, `APPROVED`, `REJECTED`.
- `app/Enums/BusinessPostType.php` — `PROMOTION`, `NEWS`, `NOTICE`.
- `app/Enums/BusinessStatus.php` — `PUBLISHED`, `DRAFT`.
- `database/migrations/*_create_categories_table.php` — categorias do guia.
- `database/migrations/*_create_businesses_table.php` — perfil do negócio + metadados OSM.
- `database/migrations/*_create_business_user_table.php` — vínculo responsável aprovado <-> empresa.
- `database/migrations/*_create_business_claims_table.php` — pedidos de reivindicação.
- `database/migrations/*_create_business_posts_table.php` — postagens da empresa.
- `app/Models/Category.php`, `Business.php`, `BusinessClaim.php`, `BusinessPost.php`.
- `app/Http/Controllers/GuideController.php` — listagem/busca pública do guia.
- `app/Http/Controllers/BusinessController.php` — página pública da empresa.
- `app/Http/Controllers/Admin/CategoryController.php` — CRUD admin de categorias.
- `app/Http/Controllers/Admin/BusinessController.php` — gestão admin de empresas.
- `app/Http/Controllers/Admin/BusinessClaimController.php` — aprovação/recusa de reivindicações.
- `app/Http/Controllers/BusinessClaimController.php` — solicitação de reivindicação pelo usuário.
- `app/Http/Controllers/Dashboard/BusinessProfileController.php` — empresa gerencia perfil.
- `app/Http/Controllers/Dashboard/BusinessPostController.php` — empresa gerencia posts.
- `app/Http/Requests/Admin/*`, `app/Http/Requests/ClaimBusinessRequest.php`, `app/Http/Requests/StoreBusinessPostRequest.php`.
- `app/Policies/BusinessPolicy.php`, `app/Policies/BusinessPostPolicy.php`.
- `app/Services/Osm/OverpassBusinessImporter.php` — consulta/importação OSM.
- `app/Console/Commands/ImportOsmBusinessesCommand.php` — `php artisan osm:import-businesses`.
- `resources/views/guide/index.blade.php`, `resources/views/guide/show.blade.php`.
- `resources/views/admin/categories/*`, `resources/views/admin/businesses/*`, `resources/views/admin/claims/*`.
- `resources/views/dashboard/businesses/*`, `resources/views/dashboard/posts/*`.
- `database/factories/CategoryFactory.php`, `BusinessFactory.php`, `BusinessClaimFactory.php`, `BusinessPostFactory.php`.
- `tests/Feature/Guide/*`, `tests/Feature/Admin/*`, `tests/Feature/Business/*`, `tests/Unit/Osm/*`.

### Modificar
- `routes/web.php` — rotas públicas, dashboard empresa, admin guia/reivindicações.
- `resources/views/components/admin/sidebar.blade.php` — ativar Guia/Empresas.
- `resources/views/home.blade.php` — apontar cards/busca para guia real.
- `app/Models/User.php` — relações `businesses()`, `businessClaims()`.
- `app/Providers/AppServiceProvider.php` ou policies auto-discovery (se necessário).

### Responsabilidades
- Importador OSM não conhece HTTP controllers; retorna/insere modelos.
- Policies centralizam autorização de edição/publicação.
- Controllers finos: validação em FormRequest, autorização via policy, persistência simples.

---

### Task 1: Categorias do guia

**Files:**
- Create: `database/migrations/*_create_categories_table.php`, `app/Models/Category.php`, `app/Enums/` (nenhum), `database/factories/CategoryFactory.php`, `app/Http/Controllers/Admin/CategoryController.php`, `app/Http/Requests/Admin/StoreCategoryRequest.php`, `app/Http/Requests/Admin/UpdateCategoryRequest.php`, `resources/views/admin/categories/index.blade.php`, `resources/views/admin/categories/create.blade.php`, `resources/views/admin/categories/edit.blade.php`
- Modify: `routes/web.php`, `resources/views/components/admin/sidebar.blade.php`
- Test: `tests/Feature/Admin/CategoryManagementTest.php`

**Interfaces:**
- Consumes: auth/admin middleware existente.
- Produces: `Category` com `name`, `slug`, `type` (`guide` default), `is_active`; rotas admin `admin.categories.*`.

- [ ] **Step 1: Escrever teste falhando para admin criar categoria**

```php
it('allows super admin to create guide categories', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Farmácias',
        'slug' => 'farmacias',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseHas('categories', ['slug' => 'farmacias', 'name' => 'Farmácias']);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=CategoryManagementTest`
Expected: FAIL (rota/tabela inexistente).

- [ ] **Step 3: Implementar migration, model, requests, controller, views**

Migration `categories`: `id`, `name`, `slug` unique, `type` string default `guide`, `is_active` boolean default true, timestamps. Model com fillable/casts. Controller resource admin com index/create/store/edit/update/destroy. Views simples no layout admin, estilo profissional.

- [ ] **Step 4: Registrar rotas e ativar item "Guia" ou "Categorias" na sidebar admin**

Adicionar `Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(...)` com `Route::resource('categories', ...)`. Atualizar sidebar para link real de categorias/guia.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=CategoryManagementTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Models/Category.php app/Http/Controllers/Admin/CategoryController.php app/Http/Requests/Admin database/migrations/*categories* database/factories/CategoryFactory.php resources/views/admin/categories routes/web.php resources/views/components/admin/sidebar.blade.php tests/Feature/Admin/CategoryManagementTest.php
git commit -m "feat: add admin guide categories"
```

---

### Task 2: Modelagem de empresas e perfis públicos

**Files:**
- Create: `app/Enums/BusinessStatus.php`, migration `*_create_businesses_table.php`, `app/Models/Business.php`, `database/factories/BusinessFactory.php`, `app/Http/Controllers/GuideController.php`, `app/Http/Controllers/BusinessController.php`, `resources/views/guide/index.blade.php`, `resources/views/guide/show.blade.php`
- Modify: `routes/web.php`, `resources/views/home.blade.php`
- Test: `tests/Feature/Guide/GuideBrowsingTest.php`

**Interfaces:**
- Consumes: `Category`.
- Produces: `Business` público com slug, dados de contato/endereço, status publicado, relação `category`; rotas `guide.index`, `guide.show`.

- [ ] **Step 1: Escrever teste falhando para listagem e página pública**

```php
it('shows published businesses in the public guide', function () {
    $category = Category::factory()->create(['name' => 'Farmácias', 'slug' => 'farmacias']);
    $business = Business::factory()->create([
        'name' => 'Farmácia do Zé',
        'slug' => 'farmacia-do-ze',
        'category_id' => $category->id,
        'status' => BusinessStatus::PUBLISHED,
    ]);

    $this->get(route('guide.index'))->assertOk()->assertSee('Farmácia do Zé');
    $this->get(route('guide.show', $business))->assertOk()->assertSee('Farmácia do Zé');
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=GuideBrowsingTest`
Expected: FAIL.

- [ ] **Step 3: Implementar schema e models**

`businesses`: `id`, `category_id` nullable FK, `name`, `slug` unique, `description` text nullable, `address`, `neighborhood`, `city` default `Jarinu`, `state` default `SP`, `phone`, `whatsapp`, `email`, `website`, `instagram`, `facebook`, `opening_hours` text nullable, `latitude` decimal nullable, `longitude` decimal nullable, `osm_type` string nullable, `osm_id` bigint nullable, `status` string default published, `is_claimed` boolean default false, timestamps. Índice único composto `osm_type, osm_id` quando não nulos (ou unique index normal com suporte a null conforme MySQL; validar estratégia). Casts para enum/status/bool.

- [ ] **Step 4: Implementar controllers e views públicas**

`GuideController@index`: busca por `q`, filtro por categoria, paginação, apenas publicados. `BusinessController@show`: página do perfil com dados, contato externo, selo “Não reivindicado” quando aplicável. Home ganha link/busca para guia.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=GuideBrowsingTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Enums/BusinessStatus.php app/Models/Business.php app/Http/Controllers/GuideController.php app/Http/Controllers/BusinessController.php database/migrations/*businesses* database/factories/BusinessFactory.php resources/views/guide routes/web.php resources/views/home.blade.php tests/Feature/Guide/GuideBrowsingTest.php
git commit -m "feat: add public business guide"
```

---

### Task 3: Importação OSM idempotente

**Files:**
- Create: `app/Services/Osm/OverpassBusinessImporter.php`, `app/Console/Commands/ImportOsmBusinessesCommand.php`, `config/osm.php` (se necessário)
- Modify: `app/Models/Business.php`, `README.md`
- Test: `tests/Unit/Osm/OverpassBusinessImporterTest.php`, `tests/Feature/Console/ImportOsmBusinessesCommandTest.php`

**Interfaces:**
- Consumes: Overpass API HTTP, `Category`, `Business`.
- Produces: comando `osm:import-businesses` com opções `--lat`, `--lon`, `--radius`; upsert por `osm_type/osm_id`.

- [ ] **Step 1: Escrever teste unitário falhando para mapeamento/upsert**

```php
it('upserts businesses by osm identifier', function () {
    $importer = app(OverpassBusinessImporter::class);

    $payload = [[
        'type' => 'node',
        'id' => 123,
        'lat' => -23.101,
        'lon' => -46.728,
        'tags' => ['name' => 'Farmácia do Zé', 'shop' => 'pharmacy', 'phone' => '11999990000'],
    ]];

    $importer->importElements($payload);
    $importer->importElements($payload);

    expect(Business::query()->where('osm_type', 'node')->where('osm_id', 123)->count())->toBe(1);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=OverpassBusinessImporterTest`
Expected: FAIL.

- [ ] **Step 3: Implementar importador e comando**

`OverpassBusinessImporter` recebe elementos Overpass, ignora sem nome, mapeia tags para categoria/contato/endereço, faz `updateOrCreate` por `osm_type/osm_id`. Comando chama Overpass para bbox/raio de Jarinu (default coords configuráveis), reporta contagem importada/atualizada/ignorada. Usar `Http::timeout()` e tratar falha de rede com erro claro.

- [ ] **Step 4: Escrever teste de comando com Http::fake**

```php
it('imports businesses from overpass', function () {
    Http::fake(['overpass-api.de/*' => Http::response(['elements' => [
        ['type' => 'node', 'id' => 1, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['name' => 'Padaria Central', 'shop' => 'bakery']],
    ]], 200)]);

    $this->artisan('osm:import-businesses')->assertExitCode(0);
    $this->assertDatabaseHas('businesses', ['osm_id' => 1, 'name' => 'Padaria Central']);
});
```

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=OverpassBusinessImporterTest && php artisan test --filter=ImportOsmBusinessesCommandTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Services/Osm app/Console/Commands/ImportOsmBusinessesCommand.php config/osm.php app/Models/Business.php README.md tests/Unit/Osm tests/Feature/Console/ImportOsmBusinessesCommandTest.php
git commit -m "feat: import guide businesses from openstreetmap"
```

---

### Task 4: Reivindicação de empresa, cadastro novo e aprovação admin

**Files:**
- Create: `app/Enums/BusinessClaimStatus.php`, migration `*_create_business_claims_table.php`, migration `*_create_business_user_table.php`, `app/Models/BusinessClaim.php`, `app/Http/Controllers/BusinessClaimController.php`, `app/Http/Controllers/Admin/BusinessClaimController.php`, `app/Http/Requests/ClaimBusinessRequest.php`, `resources/views/guide/claim.blade.php`, `resources/views/admin/claims/index.blade.php`
- Modify: `app/Models/User.php`, `app/Models/Business.php`, `routes/web.php`, `resources/views/guide/show.blade.php`, `resources/views/components/admin/sidebar.blade.php`
- Test: `tests/Feature/Business/BusinessClaimTest.php`

**Interfaces:**
- Consumes: `User`, `Business`, auth.
- Produces: `BusinessClaim` pendente; pivô `business_user` ao aprovar; rotas `claims.store`, `admin.claims.*`.

- [ ] **Step 1: Escrever teste falhando para solicitação de reivindicação**

```php
it('creates a pending claim for an unclaimed business', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => false]);

    $response = $this->actingAs($user)->post(route('businesses.claims.store', $business), [
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
        'message' => 'Sou responsável.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('business_claims', [
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING->value,
    ]);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessClaimTest`
Expected: FAIL.

- [ ] **Step 3: Implementar schema e relações**

`business_claims`: business_id, user_id, responsible_name/email/phone, proof, message, status default pending, reviewed_by, reviewed_at, review_notes. `business_user`: business_id, user_id, role (owner/manager), timestamps, unique pair. `Business` ganha `claims()`, `responsibles()`, `isClaimed()`. `User` ganha `businesses()`, `businessClaims()`.

- [ ] **Step 4: Implementar fluxo público e admin**

Usuário autenticado envia reivindicação em negócio não reivindicado. Se o negócio não existir no mapa, usuário pode solicitar cadastro de novo perfil (cria `Business` em status draft/pending review ou fluxo de claim equivalente com dados do negócio). Admin vê lista pendente, aprova/recusa. Ao aprovar: claim vira approved, business `is_claimed=true`, cria pivô business_user. Ao recusar: claim rejected com nota. Bloquear edição/publicação enquanto pendente.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=BusinessClaimTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Enums/BusinessClaimStatus.php app/Models/BusinessClaim.php app/Models/Business.php app/Models/User.php app/Http/Controllers/BusinessClaimController.php app/Http/Controllers/Admin/BusinessClaimController.php app/Http/Requests/ClaimBusinessRequest.php database/migrations/*business_claims* database/migrations/*business_user* resources/views/guide/claim.blade.php resources/views/guide/show.blade.php resources/views/admin/claims routes/web.php tests/Feature/Business/BusinessClaimTest.php
git commit -m "feat: add business claim and admin approval flow"
```

---

### Task 5: Painel da empresa e edição de perfil

**Files:**
- Create: `app/Http/Controllers/Dashboard/BusinessProfileController.php`, `app/Http/Requests/UpdateBusinessProfileRequest.php`, `app/Policies/BusinessPolicy.php`, `resources/views/dashboard/businesses/index.blade.php`, `resources/views/dashboard/businesses/edit.blade.php`
- Modify: `routes/web.php`, `app/Providers/AppServiceProvider.php` (se necessário), `resources/views/layouts/navigation.blade.php` ou navbar pública conforme padrão
- Test: `tests/Feature/Business/BusinessProfileManagementTest.php`

**Interfaces:**
- Consumes: `Business` aprovado para usuário via pivô `business_user`.
- Produces: rotas `dashboard.businesses.index/edit/update`; policy `update` para responsável aprovado ou admin.

- [ ] **Step 1: Escrever teste falhando para responsável aprovado editar perfil**

```php
it('allows approved responsible to update business profile', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => 'Farmácia do Zé',
        'description' => 'Atendimento 24h',
        'phone' => '11999990000',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('businesses', ['id' => $business->id, 'description' => 'Atendimento 24h']);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessProfileManagementTest`
Expected: FAIL.

- [ ] **Step 3: Implementar policy, request e controller**

`BusinessPolicy@update`: admin ou responsável vinculado aprovado. Controller dashboard lista empresas do usuário e permite editar campos seguros. Não permitir editar `osm_id`, `is_claimed`, `status` administrativo por usuário comum.

- [ ] **Step 4: Adicionar navegação "Minhas empresas"**

Link visível para usuário autenticado com empresas vinculadas (ou área geral de painel). Manter visual consistente.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=BusinessProfileManagementTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Dashboard/BusinessProfileController.php app/Http/Requests/UpdateBusinessProfileRequest.php app/Policies/BusinessPolicy.php resources/views/dashboard/businesses routes/web.php tests/Feature/Business/BusinessProfileManagementTest.php
git commit -m "feat: allow approved owners to manage business profiles"
```

---

### Task 6: Postagens da empresa

**Files:**
- Create: `app/Enums/BusinessPostType.php`, migration `*_create_business_posts_table.php`, `app/Models/BusinessPost.php`, `database/factories/BusinessPostFactory.php`, `app/Http/Controllers/Dashboard/BusinessPostController.php`, `app/Http/Requests/StoreBusinessPostRequest.php`, `app/Http/Requests/UpdateBusinessPostRequest.php`, `app/Policies/BusinessPostPolicy.php`, `resources/views/dashboard/posts/*`
- Modify: `app/Models/Business.php`, `routes/web.php`, `resources/views/guide/show.blade.php`
- Test: `tests/Feature/Business/BusinessPostTest.php`

**Interfaces:**
- Consumes: `Business` aprovado para responsável.
- Produces: `BusinessPost` com `title`, `body`, `type`, `published_at`, `status`; posts aparecem na página pública da empresa.

- [ ] **Step 1: Escrever teste falhando para criação de postagem**

```php
it('allows approved business owner to publish a post', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('dashboard.businesses.posts.store', $business), [
        'title' => 'Promoção da semana',
        'body' => 'Descontos especiais.',
        'type' => BusinessPostType::PROMOTION->value,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('business_posts', ['business_id' => $business->id, 'title' => 'Promoção da semana']);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessPostTest`
Expected: FAIL.

- [ ] **Step 3: Implementar modelo, policy, controller e views**

`business_posts`: business_id, user_id, title, body, type, status, published_at, timestamps. Policy: responsável aprovado ou admin pode criar/editar/remover. Página pública da empresa lista posts publicados mais recentes.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test --filter=BusinessPostTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Enums/BusinessPostType.php app/Models/BusinessPost.php app/Models/Business.php app/Http/Controllers/Dashboard/BusinessPostController.php app/Http/Requests/StoreBusinessPostRequest.php app/Http/Requests/UpdateBusinessPostRequest.php app/Policies/BusinessPostPolicy.php database/migrations/*business_posts* database/factories/BusinessPostFactory.php resources/views/dashboard/posts resources/views/guide/show.blade.php routes/web.php tests/Feature/Business/BusinessPostTest.php
git commit -m "feat: add business profile posts"
```

---

### Task 7: Gestão admin do guia e qualidade final

**Files:**
- Create: `resources/views/admin/businesses/index.blade.php`, `resources/views/admin/businesses/edit.blade.php`, `tests/Feature/Admin/BusinessManagementTest.php`
- Modify: `app/Http/Controllers/Admin/BusinessController.php`, `routes/web.php`, `resources/views/components/admin/sidebar.blade.php`, `README.md`
- Test: `tests/Feature/Admin/BusinessManagementTest.php`

**Interfaces:**
- Consumes: `Business`, `Category`, claims.
- Produces: admin consegue listar/editar/publicar/despublicar empresas e ver status de reivindicação.

- [ ] **Step 1: Escrever teste falhando para admin editar empresa**

```php
it('allows super admin to update any business', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $business = Business::factory()->create(['name' => 'Antigo']);

    $response = $this->actingAs($admin)->put(route('admin.businesses.update', $business), [
        'name' => 'Novo Nome',
        'status' => BusinessStatus::PUBLISHED->value,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('businesses', ['id' => $business->id, 'name' => 'Novo Nome']);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessManagementTest`
Expected: FAIL.

- [ ] **Step 3: Implementar admin de empresas**

CRUD/edição admin com filtros por categoria/status/reivindicação. Sidebar ativa Guia/Empresas/Reivindicações. Dashboard admin pode mostrar contagens reais de empresas/reivindicações pendentes.

- [ ] **Step 4: Atualizar README com comandos OSM e fluxo de reivindicação**

Documentar `php artisan osm:import-businesses`, variáveis/config necessárias, e nota ODbL/atribuição.

- [ ] **Step 5: Rodar verificação completa**

Run: `php artisan test && ./vendor/bin/pint --test && npm run build`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Admin/BusinessController.php resources/views/admin/businesses resources/views/components/admin/sidebar.blade.php routes/web.php README.md tests/Feature/Admin/BusinessManagementTest.php
git commit -m "feat: add admin business management and guide docs"
```

## Notes

- **ODbL/atribuição:** armazenar origem OSM (`osm_type`, `osm_id`) e incluir nota/atribuição no produto quando exibir dados derivados.
- **Moderação de posts:** plano assume publicação direta por responsável aprovado com possibilidade de admin editar/remover; se quiser pré-moderação, adicionar status `pending` em `business_posts` antes da execução.
- **Busca:** iniciar com SQL `LIKE`/filtros simples; evoluir para full-text/Scout se volume exigir.