# Guia Fase 1A — Perfil confiável e acionável Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Entregar a Fase 1A do roadmap do guia: horário estruturado com “Aberto agora”, ações rápidas no perfil, logo/galeria otimizadas do dono e aviso de duplicidade no cadastro.

**Architecture:** Evolução incremental do monolito Laravel/Blade existente. Horário estruturado fica em JSON no `businesses` com serviço PHP puro para cálculo de status (timezone `America/Sao_Paulo`, feriados admin). Logo em coluna no negócio; galeria em tabela `business_images`. Otimização de imagem com GD (já disponível), sem nova dependência. UI segue layouts públicos/admin/dashboard existentes.

**Tech Stack:** PHP 8.2+, Laravel 11, MySQL, Blade, Tailwind CSS, Alpine.js, Pest, GD.

**Spec:** `docs/superpowers/specs/2026-12-01-guia-fase-1a-design.md`

## Global Constraints

- Stack definida: **Laravel + MySQL**. Não trocar.
- Visual profissional/confiável, “empresa grande”; evitar aparência amadora.
- Admin (super admin) tem controle total pelo painel.
- Mesma conta pode ser pessoa física e gerenciar empresas; não forçar conta separada.
- Administração estilo CMS/painel.
- Sem chat interno, sem rede social (sem curtir/comentar/compartilhar/seguir).
- Contato externo seguro: links/tel/WhatsApp/URLs só `http/https` ou protocolos seguros; sem HTML injetado.
- Edição/publicação de perfil por dono aprovado via `business_user` pivot ou admin, nunca apenas `is_claimed`.
- Não remover `opening_hours` texto legado; usar como fallback quando não houver estruturado.

## Review Focus

- **Horário inválido/malformado:** JSON ausente, formato inválido, intervalo com `close <= open`, dia ausente — sistema deve cair para `unknown`/fallback texto, nunca badge “Aberto agora” incorreto.
- **Upload malicioso/excessivo:** mais de 8 fotos, arquivo não-imagem, imagem grande demais, nome de arquivo malicioso — rejeitar com validação clara; armazenar apenas arquivos gerados pelo servidor.
- **Autorização:** usuário não responsável (mesmo com negócio reivindicado) não pode alterar logo/galeria/horário; admin pode.
- **Feriado e borda de horário:** feriado cadastrado deve fechar; “Fecha em 30 min” só dentro da janela correta; cálculo usa `America/Sao_Paulo`.
- **Duplicidade no cadastro:** busca por nome parecido não pode causar erro com input estranho, não deve expor dados sensíveis além do necessário (nome/slug/link público), e não deve bloquear cadastro legítimo automaticamente.

## File Structure

### Criar
- `database/migrations/*_add_opening_hours_structured_and_logo_to_businesses_table.php`
- `database/migrations/*_create_business_images_table.php`
- `database/migrations/*_create_holidays_table.php`
- `app/Models/BusinessImage.php`
- `app/Models/Holiday.php`
- `database/factories/BusinessImageFactory.php`
- `database/factories/HolidayFactory.php`
- `app/Services/Business/OpeningHoursEvaluator.php` — calcula status aberto/fechado/próxima abertura.
- `app/Services/Business/BusinessImageService.php` — valida/processa WebP + variantes, remove arquivos.
- `app/Http/Controllers/Admin/HolidayController.php`
- `app/Http/Requests/Admin/HolidayRequest.php`
- `app/Http/Requests/Dashboard/UpdateBusinessHoursRequest.php` (ou incorporar no request existente se ficar claro; preferir request dedicado para horas/imagens se o existente ficar inchado).
- `app/Http/Requests/Dashboard/UpdateBusinessImagesRequest.php`
- `resources/views/admin/holidays/*.blade.php`
- `tests/Unit/Business/OpeningHoursEvaluatorTest.php`
- `tests/Unit/Business/BusinessImageServiceTest.php`
- `tests/Feature/Admin/HolidayManagementTest.php`
- `tests/Feature/Business/BusinessHoursTest.php`
- `tests/Feature/Business/BusinessImagesTest.php`
- `tests/Feature/Guide/BusinessProfileActionsTest.php`
- `tests/Feature/Guide/BusinessDuplicateSuggestionTest.php`

### Modificar
- `app/Models/Business.php` — fillable/casts/relations/logo+gallery helpers.
- `app/Models/Holiday.php` (created) — casts/scopes.
- `database/factories/BusinessFactory.php` — novos campos.
- `app/Http/Requests/UpdateBusinessProfileRequest.php` — regras de horas estruturadas e logo/galeria conforme estratégia escolhida.
- `app/Http/Requests/Admin/UpdateBusinessRequest.php` — herda/ajusta.
- `app/Http/Controllers/Dashboard/BusinessProfileController.php` — salvar horas/logo/galeria.
- `app/Http/Controllers/Admin/BusinessController.php` — editar novos campos.
- `app/Http/Controllers/BusinessClaimController.php` ou endpoint dedicado — sugestão de duplicados.
- `resources/views/dashboard/businesses/edit.blade.php` — editor de horário, upload logo/galeria.
- `resources/views/admin/businesses/edit.blade.php` — campos novos.
- `resources/views/guide/show.blade.php` — barra de ações, status de horário, galeria/logo.
- `resources/views/guide/index.blade.php` — badge aberto/fechado, logo.
- `resources/views/guide/register-business.blade.php` — aviso de nomes parecidos.
- `routes/web.php` — rotas para holidays admin e endpoint de sugestão.
- `resources/views/components/admin/sidebar.blade.php` — link Feriados/Config guia se necessário.

### Testar (existentes a manter verdes)
- `tests/Feature/Business/BusinessProfileManagementTest.php`
- `tests/Feature/Guide/GuideBrowsingTest.php`
- `tests/Feature/Admin/BusinessManagementTest.php`

---

### Task 1: Schema e modelos base da 1A

**Files:**
- Create: `database/migrations/*_add_opening_hours_structured_and_logo_to_businesses_table.php`
- Create: `database/migrations/*_create_business_images_table.php`
- Create: `database/migrations/*_create_holidays_table.php`
- Create: `app/Models/BusinessImage.php`
- Create: `app/Models/Holiday.php`
- Create: `database/factories/BusinessImageFactory.php`
- Create: `database/factories/HolidayFactory.php`
- Modify: `app/Models/Business.php`
- Modify: `database/factories/BusinessFactory.php`
- Test: `tests/Feature/Business/BusinessHoursDataTest.php`

**Interfaces:**
- Consumes: tabela `businesses` existente.
- Produces: `Business::$opening_hours_structured` (array|null cast), `Business::$logo_path`; `Business::images()` HasMany; `Business::holidays` não relacionado diretamente (Holiday é global); `Holiday` model com `date`, `name`, `is_recurring`.

- [ ] **Step 1: Escrever teste falhando para casts/relations**

```php
<?php

use App\Models\Business;
use App\Models\BusinessImage;
use App\Models\Holiday;

it('casts opening hours structured as array', function () {
    $business = Business::factory()->create([
        'opening_hours_structured' => [
            'days' => ['mon' => [['open' => '08:00', 'close' => '18:00']]],
        ],
    ]);

    expect($business->fresh()->opening_hours_structured)->toBeArray()
        ->and($business->fresh()->opening_hours_structured['days']['mon'][0]['open'])->toBe('08:00');
});

it('has business images relation ordered by position', function () {
    $business = Business::factory()->create();
    BusinessImage::factory()->for($business)->create(['position' => 2]);
    BusinessImage::factory()->for($business)->create(['position' => 1]);

    expect($business->images()->pluck('position')->all())->toBe([1, 2]);
});

it('creates holidays', function () {
    $holiday = Holiday::factory()->create(['name' => 'Aniversário de Jarinu', 'date' => '2026-03-28']);

    expect($holiday->fresh()->name)->toBe('Aniversário de Jarinu');
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessHoursDataTest`
Expected: FAIL (colunas/tabelas/models inexistentes).

- [ ] **Step 3: Criar migrations e models**

Migration businesses add: `opening_hours_structured` json nullable, `logo_path` string nullable. `business_images`: `id`, `foreignId business_id constrained cascadeOnDelete`, `string path`, `json variants nullable`, `string alt_text nullable`, `unsignedInteger position default 0`, timestamps. `holidays`: `id`, `date date unique`, `string name`, `boolean is_recurring default false`, timestamps. Model `BusinessImage` com belongsTo business, casts variants array, e `deleted` event para remover path/variants do disco `public`. Model `Holiday` com casts date/is_recurring. `Business` adiciona fillable/casts/`images()` HasMany ordenado por position e helper `logoUrl()`.

- [ ] **Step 4: Atualizar factories**

`BusinessFactory`: defaults `opening_hours_structured => null`, `logo_path => null`. Criar `BusinessImageFactory` e `HolidayFactory` com estados mínimos.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=BusinessHoursDataTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add database/migrations/*opening_hours_structured* database/migrations/*business_images* database/migrations/*holidays* app/Models/Business.php app/Models/BusinessImage.php app/Models/Holiday.php database/factories/BusinessFactory.php database/factories/BusinessImageFactory.php database/factories/HolidayFactory.php tests/Feature/Business/BusinessHoursDataTest.php
git commit -m "feat: add business hours, logo and holiday schema"
```

---

### Task 2: Serviço de cálculo de horário (Aberto agora)

**Files:**
- Create: `app/Services/Business/OpeningHoursEvaluator.php`
- Create: `tests/Unit/Business/OpeningHoursEvaluatorTest.php`
- Modify: `app/Models/Business.php` (helper `openingStatus(?Carbon $now = null): array` ou DTO; manter simples)

**Interfaces:**
- Consumes: `Business->opening_hours_structured`, `Holiday` records, `now` (Carbon).
- Produces: array/DTO com `state` (`open|closing_soon|closed|unknown`), `label`, `detail`, `is_open` bool. Usado por views 1A e filtros 1B.

- [ ] **Step 1: Escrever testes unitários falhando (RED)**

Cobrir em `OpeningHoursEvaluatorTest`:
- sem estruturado => `unknown`.
- dia com intervalo atual => `open`, detalhe fecha às HH:MM.
- faltando 30 min ou menos => `closing_soon`.
- fora do intervalo mas abre depois no mesmo dia => `closed`, detalhe “Abre hoje às HH:MM”.
- dia fechado => `closed` com próximo dia útil.
- feriado => `closed` com nome do feriado.
- JSON inválido/formato inesperado => `unknown` (sem exception).

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=OpeningHoursEvaluatorTest`
Expected: FAIL (classe inexistente).

- [ ] **Step 3: Implementar `OpeningHoursEvaluator`**

Assinatura sugerida:

```php
class OpeningHoursEvaluator
{
    /** @return array{state:string,label:string,detail:?string,is_open:bool} */
    public function forBusiness(Business $business, ?\Carbon\CarbonInterface $now = null): array;
}
```

Regras: timezone `America/Sao_Paulo`; usar chaves `mon..sun`; ignorar intervalos inválidos; não cruzar meia-noite; feriado por `holidays.date` (ou recorrente mês-dia) fecha o dia.

- [ ] **Step 4: Adicionar helper em `Business`**

Ex.: `public function openingStatus(?\Carbon\CarbonInterface $now = null): array` delegando para o evaluator (resolver via container ou instanciar simples). Não colocar regra pesada na view.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=OpeningHoursEvaluatorTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Services/Business/OpeningHoursEvaluator.php app/Models/Business.php tests/Unit/Business/OpeningHoursEvaluatorTest.php
git commit -m "feat: evaluate business opening hours status"
```

---

### Task 3: Feriados no admin

**Files:**
- Create: `app/Http/Controllers/Admin/HolidayController.php`
- Create: `app/Http/Requests/Admin/HolidayRequest.php`
- Create: `resources/views/admin/holidays/index.blade.php`
- Create: `resources/views/admin/holidays/create.blade.php`
- Create: `resources/views/admin/holidays/edit.blade.php`
- Create: `resources/views/admin/holidays/_form.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/components/admin/sidebar.blade.php`
- Test: `tests/Feature/Admin/HolidayManagementTest.php`

**Interfaces:**
- Consumes: `Holiday` model.
- Produces: rotas `admin.holidays.*`, CRUD admin protegido por `auth,admin`.

- [ ] **Step 1: Escrever teste falhando**

```php
it('allows super admin to create holidays used by opening hours', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $this->actingAs($admin)->post(route('admin.holidays.store'), [
        'name' => 'Aniversário de Jarinu',
        'date' => '2026-03-28',
        'is_recurring' => true,
    ])->assertRedirect(route('admin.holidays.index'));

    $this->assertDatabaseHas('holidays', ['name' => 'Aniversário de Jarinu', 'is_recurring' => true]);
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=HolidayManagementTest`
Expected: FAIL.

- [ ] **Step 3: Implementar CRUD admin**

Request valida `name` required string max 255, `date` required date unique (ignore current on update), `is_recurring` boolean. Controller resource (index/create/store/edit/update/destroy). Views no layout admin, lista simples com data/nome/recorrente.

- [ ] **Step 4: Rotas e sidebar**

Adicionar resource `holidays` em `routes/web.php` no grupo admin. Adicionar item “Feriados” na sidebar admin (ícone apropriado, ativo em `admin.holidays.*`).

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=HolidayManagementTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Admin/HolidayController.php app/Http/Requests/Admin/HolidayRequest.php resources/views/admin/holidays routes/web.php resources/views/components/admin/sidebar.blade.php tests/Feature/Admin/HolidayManagementTest.php
git commit -m "feat: add admin holiday management"
```

---

### Task 4: Editor de horário estruturado no painel do dono/admin

**Files:**
- Modify: `app/Http/Requests/UpdateBusinessProfileRequest.php`
- Modify: `app/Http/Requests/Admin/UpdateBusinessRequest.php` (se necessário)
- Modify: `app/Http/Controllers/Dashboard/BusinessProfileController.php`
- Modify: `app/Http/Controllers/Admin/BusinessController.php`
- Modify: `resources/views/dashboard/businesses/edit.blade.php`
- Modify: `resources/views/admin/businesses/edit.blade.php`
- Test: `tests/Feature/Business/BusinessHoursTest.php`

**Interfaces:**
- Consumes: `OpeningHoursEvaluator` (indiretamente via model helper na exibição), `Business` fields.
- Produces: dono aprovado/admin pode salvar `opening_hours_structured`; texto legado continua salvo/editável.

- [ ] **Step 1: Escrever testes falhando (RED)**

```php
it('allows approved responsible to save structured opening hours', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $payload = [
        'name' => $business->name,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertRedirect();

    expect($business->fresh()->opening_hours_structured['days']['mon'][0]['open'])->toBe('08:00');
});
```

Incluir casos: intervalo inválido (`close <= open`) rejeitado; usuário não responsável recebe 403; admin consegue salvar.

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessHoursTest`
Expected: FAIL.

- [ ] **Step 3: Validar e persistir horário estruturado**

Adicionar regras em `UpdateBusinessProfileRequest` para `opening_hours_structured` (nullable array) e subcampos `opening_hours_structured.days.*.*.open|close` com `date_format:H:i` e validação customizada garantindo close > open. Normalizar dias ausentes para arrays vazios no prepare/normalização antes de salvar (serviço pequeno ou método privado no request/controller — manter claro).

- [ ] **Step 4: UI do editor de horário**

No dashboard edit e admin edit: substituir/acompanhar textarea legado por editor simples (Alpine) com 7 dias, toggle fechado, adicionar/remover intervalo. Manter campo texto legado visível como “Observações/horário em texto (fallback)” ou rotular claramente para não perder dado. Não depender de JS pesado.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=BusinessHoursTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Requests/UpdateBusinessProfileRequest.php app/Http/Requests/Admin/UpdateBusinessRequest.php app/Http/Controllers/Dashboard/BusinessProfileController.php app/Http/Controllers/Admin/BusinessController.php resources/views/dashboard/businesses/edit.blade.php resources/views/admin/businesses/edit.blade.php tests/Feature/Business/BusinessHoursTest.php
git commit -m "feat: edit structured business opening hours"
```

---

### Task 5: Logo e galeria de fotos (upload, otimização, remoção)

**Files:**
- Create: `app/Services/Business/BusinessImageService.php`
- Create: `app/Http/Requests/Dashboard/UpdateBusinessImagesRequest.php` (ou integrar cuidadosamente nos requests existentes)
- Create: `tests/Unit/Business/BusinessImageServiceTest.php`
- Create: `tests/Feature/Business/BusinessImagesTest.php`
- Modify: `app/Models/Business.php` (helpers para logo url/galeria)
- Modify: `app/Http/Controllers/Dashboard/BusinessProfileController.php`
- Modify: `app/Http/Controllers/Admin/BusinessController.php`
- Modify: `resources/views/dashboard/businesses/edit.blade.php`
- Modify: `resources/views/admin/businesses/edit.blade.php`

**Interfaces:**
- Consumes: GD, disco `public`, `BusinessImage`.
- Produces: logo/galeria salvos em WebP com variantes; limites validados (max 8 galeria, tipo, tamanho).

- [ ] **Step 1: Escrever testes falhando (RED)**

Unit `BusinessImageServiceTest`: gera webp/variantes e remove arquivos. Feature `BusinessImagesTest`: dono aprovado envia logo e 2 fotos; rejeita 9ª foto; rejeita arquivo inválido; usuário não responsável recebe 403; remove foto.

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessImageServiceTest && php artisan test --filter=BusinessImagesTest`
Expected: FAIL.

- [ ] **Step 3: Implementar `BusinessImageService`**

Assinatura sugerida:

```php
class BusinessImageService
{
    /** @return array{path:string,variants:array<string,string>} */
    public function storeImage(UploadedFile $file, string $directory): array;
    public function deleteImage(?string $path, ?array $variants = null): void;
}
```

Usar GD para ler jpg/png/webp, limitar dimensão máxima razoável, gerar WebP principal + variantes (ex.: thumb 320, medium 960). Salvar com nomes gerados (`Str::uuid()`), nunca nome original no path.

- [ ] **Step 4: Integrar upload/remover no perfil dono/admin**

Requests aceitam `logo` (nullable image), `gallery` (nullable array max 8 total considerando existentes), `gallery.*` image, `remove_gallery` array de ids, `remove_logo` boolean. Controllers autorizam por policy/pivot+admin, aplicam limite total, armazenam via service, removem arquivos ao deletar.

- [ ] **Step 5: UI de upload**

Adicionar seções “Logo” e “Fotos da empresa” nos forms dashboard/admin com preview atual, input file, remover. Manter acessível e simples.

- [ ] **Step 6: Rodar testes**

Run: `php artisan test --filter=BusinessImageServiceTest && php artisan test --filter=BusinessImagesTest`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add app/Services/Business/BusinessImageService.php app/Models/Business.php app/Models/BusinessImage.php app/Http/Controllers/Dashboard/BusinessProfileController.php app/Http/Controllers/Admin/BusinessController.php app/Http/Requests/UpdateBusinessProfileRequest.php app/Http/Requests/Admin/UpdateBusinessRequest.php resources/views/dashboard/businesses/edit.blade.php resources/views/admin/businesses/edit.blade.php tests/Unit/Business/BusinessImageServiceTest.php tests/Feature/Business/BusinessImagesTest.php
git commit -m "feat: add business logo and gallery uploads"
```

---

### Task 6: Perfil público — ações, horário e galeria

**Files:**
- Modify: `resources/views/guide/show.blade.php`
- Modify: `app/Models/Business.php` (helpers: `logoUrl()`, `mapsDirectionsUrl()`, `shareUrl()`)
- Create: `tests/Feature/Guide/BusinessProfileActionsTest.php`

**Interfaces:**
- Consumes: `openingStatus()`, `logo_path`, `images`, `whatsappUrl()`, `phone`, `latitude/longitude/address`.
- Produces: barra de ações, status de horário visível, galeria/logo no perfil público.

- [ ] **Step 1: Escrever teste falhando (RED)**

```php
it('shows top actions and open now status on business profile', function () {
    Carbon::setTestNow('2026-12-01 10:00:00'); // terça
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'phone' => '11999990000',
        'whatsapp' => '11999990000',
        'latitude' => -23.101,
        'longitude' => -46.728,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [['open' => '08:00', 'close' => '18:00']],
                'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertSee('Aberto agora');
    $response->assertSee('Como chegar');
    $response->assertSee('Copiar link');
    $response->assertSee('tel:11999990000');
});
```

Incluir: fallback texto legado quando sem estruturado; sem badge incorreto.

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessProfileActionsTest`
Expected: FAIL.

- [ ] **Step 3: Implementar UI**

Na `guide.show`: adicionar barra de ações destacada (Ligar, WhatsApp, Como chegar, Compartilhar/Copiar). “Como chegar” usa lat/lng se existir, senão busca por endereço. Compartilhar usa `navigator.share` com fallback copiar (`navigator.clipboard` / fallback). Mostrar status calculado e horários por dia. Mostrar galeria quando houver; usar logo no hero/avatar quando houver.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test --filter=BusinessProfileActionsTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views/guide/show.blade.php app/Models/Business.php tests/Feature/Guide/BusinessProfileActionsTest.php
git commit -m "feat: add business profile actions hours and gallery"
```

---

### Task 7: Guia index — badge aberto/fechado e logo

**Files:**
- Modify: `app/Http/Controllers/GuideController.php` (se precisar eager load images/logo/count; manter paginação)
- Modify: `resources/views/guide/index.blade.php`
- Modify: `tests/Feature/Guide/GuideBrowsingTest.php` ou criar `tests/Feature/Guide/GuideOpeningStatusTest.php`

**Interfaces:**
- Consumes: `Business::openingStatus()`, logo URL.
- Produces: card mostra badge “Aberto agora/Fechado” quando status conhecido; logo quando existir.

- [ ] **Step 1: Escrever teste falhando (RED)**

```php
it('shows open now badge on guide listing when business is open', function () {
    Carbon::setTestNow('2026-12-01 10:00:00');
    Category::factory()->create(['slug' => 'farmacias', 'name' => 'Farmácias']);
    Business::factory()->create([
        'name' => 'Farmácia Aberta',
        'slug' => 'farmacia-aberta',
        'status' => BusinessStatus::PUBLISHED,
        'opening_hours_structured' => ['days' => ['tue' => [['open' => '08:00', 'close' => '18:00']], 'mon'=>[], 'wed'=>[], 'thu'=>[], 'fri'=>[], 'sat'=>[], 'sun'=>[]]],
    ]);

    $this->get(route('guide.index'))->assertOk()->assertSee('Aberto agora');
});
```

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=GuideOpeningStatusTest` (ou filtro escolhido)
Expected: FAIL.

- [ ] **Step 3: Implementar badge/logo nos cards**

Calcular status apenas para itens da página atual. Exibir badge discreto e confiável; se `unknown`, não mostrar badge de aberto/fechado. Usar logo quando existir.

- [ ] **Step 4: Rodar testes**

Run: `php artisan test --filter=Guide`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/GuideController.php resources/views/guide/index.blade.php tests/Feature/Guide/GuideOpeningStatusTest.php
git commit -m "feat: show opening status and logo in guide listing"
```

---

### Task 8: Aviso de nomes parecidos no cadastro de empresa

**Files:**
- Modify: `app/Http/Controllers/BusinessClaimController.php` (ou criar endpoint dedicado)
- Modify: `resources/views/guide/register-business.blade.php`
- Modify: `routes/web.php` (se endpoint novo)
- Create: `tests/Feature/Guide/BusinessDuplicateSuggestionTest.php`

**Interfaces:**
- Consumes: `Business` nome/slug/status.
- Produces: endpoint/consulta autenticada que retorna sugestões de empresas publicadas com nome parecido; UI mostra aviso com link para perfil/reivindicação.

- [ ] **Step 1: Escrever teste falhando (RED)**

```php
it('suggests similar businesses when registering a new business', function () {
    $user = User::factory()->create();
    Business::factory()->create(['name' => 'Padaria Central', 'slug' => 'padaria-central', 'status' => BusinessStatus::PUBLISHED]);

    $response = $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => 'Padaria Centrl']));

    $response->assertOk();
    $response->assertJsonFragment(['name' => 'Padaria Central']);
});
```

Testar também que não retorna rascunhos não públicos/inativos e que input vazio retorna vazio.

- [ ] **Step 2: Rodar para ver falhar**

Run: `php artisan test --filter=BusinessDuplicateSuggestionTest`
Expected: FAIL.

- [ ] **Step 3: Implementar sugestão**

Criar endpoint GET autenticado (ex.: `guide/register-business/suggestions?name=`) retornando JSON limitado (ex.: 5 itens) com `name`, `slug`, `url`, `is_claimed`. Busca simples e segura: normalizar string (lower, remover acentos), usar `LIKE` em nome normalizado/coluna ou comparação PHP sobre conjunto pequeno recente; se volume crescer, evoluir depois. Não bloquear cadastro.

- [ ] **Step 4: UI no formulário de cadastro**

No `register-business.blade.php`, adicionar Alpine/JS com debounce no campo nome, chamando endpoint e exibindo aviso não bloqueante com links para perfil/reivindicar.

- [ ] **Step 5: Rodar testes**

Run: `php artisan test --filter=BusinessDuplicateSuggestionTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/BusinessClaimController.php resources/views/guide/register-business.blade.php routes/web.php tests/Feature/Guide/BusinessDuplicateSuggestionTest.php
git commit -m "feat: warn about similar businesses during registration"
```

---

### Task 9: Verificação final, qualidade e docs

**Files:**
- Modify: `README.md` (se necessário para novas capacidades/env vars)
- Modify: `docs/superpowers/specs/2026-12-01-guia-superior-roadmap.md` (marcar progresso)
- Test: suíte completa

- [ ] **Step 1: Rodar verificação completa**

Run: `php artisan test`
Expected: PASS.

- [ ] **Step 2: Rodar Pint e build**

Run: `./vendor/bin/pint --test && npm run build`
Expected: PASS.

- [ ] **Step 3: Verificação manual rápida**

Checar: editar horário/logo/galeria como dono; ver perfil público com ações/status/galeria; ver badge na listagem; cadastrar nome parecido; admin feriados.

- [ ] **Step 4: Atualizar roadmap/spec status**

Marcar 1A como implementada (ou status real) no roadmap e na spec.

- [ ] **Step 5: Commit**

```bash
git add README.md docs/superpowers/specs/2026-12-01-guia-superior-roadmap.md docs/superpowers/specs/2026-12-01-guia-fase-1a-design.md
git commit -m "docs: mark guia fase 1a progress"
```
