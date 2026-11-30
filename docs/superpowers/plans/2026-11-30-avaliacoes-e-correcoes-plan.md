# Avaliações e Correções de Comércios — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Na página de cada comércio, mostrar que o perfil veio de dados públicos, permitir avaliações moderadas (login) e reportes de dados errados (sem login), com moderação e aviso por e-mail no admin.

**Architecture:** Dois modelos novos (`BusinessReview`, `BusinessCorrection`) seguindo o padrão de moderação de classificados/reivindicações: status em enum, filas no admin, rate limit nomeado. Avisos ao admin por Notification de e-mail na fila (`ShouldQueue`), enviados a todos os usuários com `UserRole::SUPER_ADMIN`.

**Tech Stack:** Laravel 11, Blade + Tailwind + Alpine, Pest, MySQL (testes em SQLite em memória).

**Spec:** `docs/superpowers/specs/2026-11-30-avaliacoes-e-correcoes-design.md`

## Global Constraints

- Textos da interface em português do Brasil, no tom do site.
- Avaliar exige login; reportar erro não exige.
- Uma avaliação por usuário por comércio (`unique(business_id, user_id)`); avaliar de novo atualiza a avaliação e ela volta para `pending`.
- Média e contagem consideram só avaliações `approved`.
- Nota de 1 a 5 obrigatória; comentário opcional, até 1000 caracteres.
- Correção: texto obrigatório (10 a 2000 caracteres); nome (até 100) e contato (até 150) opcionais.
- Limites: `business-reviews` = 10/hora por usuário; `business-corrections` = 5/hora por usuário ou IP.
- Notificações implementam `ShouldQueue`; falha de SMTP nunca quebra a requisição pública.
- Só comércios `BusinessStatus::PUBLISHED` aceitam avaliação ou correção (404 nos demais).
- Fica de fora: resposta do dono, fotos nas avaliações, `MustVerifyEmail`.

## Review Focus

1. Avaliação editada depois de aprovada: deve sair da média até nova aprovação (teste na Task 3).
2. Comércio em rascunho/recusado recebendo POST direto: 404 (testes nas Tasks 3 e 4).
3. Comentário com HTML/script: exibido escapado (`{{ }}`), nunca `{!! !!}` (teste na Task 5).
4. Nenhum admin cadastrado: o envio não pode quebrar (teste na Task 2).
5. Usuário logado reportando erro: grava `user_id`, mas o nome/contato continuam opcionais (teste na Task 4).

---

### Task 1: Modelos, migrations e enums

**Files:**
- Create: `app/Enums/BusinessReviewStatus.php`, `app/Enums/BusinessCorrectionStatus.php`
- Create: `database/migrations/2026_11_30_110000_create_business_reviews_table.php`, `database/migrations/2026_11_30_110001_create_business_corrections_table.php`
- Create: `app/Models/BusinessReview.php`, `app/Models/BusinessCorrection.php`
- Create: `database/factories/BusinessReviewFactory.php`, `database/factories/BusinessCorrectionFactory.php`
- Modify: `app/Models/Business.php` (relações e helpers de nota)
- Test: `tests/Feature/Reviews/BusinessReviewModelTest.php`

**Interfaces:**
- Produces:
  - `enum BusinessReviewStatus: string { PENDING='pending'; APPROVED='approved'; REJECTED='rejected'; label(): string; badgeClasses(): string }` (labels: "Em análise", "Aprovada", "Recusada").
  - `enum BusinessCorrectionStatus: string { PENDING='pending'; RESOLVED='resolved'; label(): string; badgeClasses(): string }` (labels: "Aberta", "Resolvida").
  - `business_reviews`: `id, business_id (fk cascade), user_id (fk cascade), rating tinyint, comment text null, status string default pending, reviewed_by (fk users null, nullOnDelete), reviewed_at timestamp null, timestamps, unique(business_id,user_id), index(business_id,status)`.
  - `business_corrections`: `id, business_id (fk cascade), user_id (fk null, nullOnDelete), message text, name string null, contact string null, ip_address string(45) null, status string default pending, resolved_by (fk users null), resolved_at timestamp null, timestamps, index(status)`.
  - `BusinessReview`: casts `status` → enum, `reviewed_at` → datetime, `rating` → integer; `business()`, `user()`, `reviewer()`; `scopeApproved(Builder)`.
  - `BusinessCorrection`: casts `status` → enum, `resolved_at` → datetime; `business()`, `user()`, `resolver()`.
  - `Business::reviews(): HasMany`, `Business::approvedReviews(): HasMany`, `Business::corrections(): HasMany`.

- [ ] **Step 1: Write failing tests**

```php
it('averages only approved reviews', function () {
    $business = Business::factory()->create();
    BusinessReview::factory()->for($business)->create(['rating' => 5, 'status' => BusinessReviewStatus::APPROVED]);
    BusinessReview::factory()->for($business)->create(['rating' => 3, 'status' => BusinessReviewStatus::APPROVED]);
    BusinessReview::factory()->for($business)->create(['rating' => 1, 'status' => BusinessReviewStatus::PENDING]);

    $business->loadAvg('approvedReviews', 'rating')->loadCount('approvedReviews');

    expect((float) $business->approved_reviews_avg_rating)->toBe(4.0)
        ->and($business->approved_reviews_count)->toBe(2);
});

it('allows one review per user per business', function () {
    $review = BusinessReview::factory()->create();
    BusinessReview::factory()->create(['business_id' => $review->business_id, 'user_id' => $review->user_id]);
})->throws(QueryException::class);
```

- [ ] **Step 2:** `php artisan test tests/Feature/Reviews/BusinessReviewModelTest.php` → FAIL (classe inexistente).
- [ ] **Step 3:** Implementar enums, migrations, modelos, factories (review factory: `rating` 1–5, `comment` frase, `status` PENDING; correction factory: `message` frase, `status` PENDING) e as relações em `Business`.
- [ ] **Step 4:** Rodar o teste → PASS; `php artisan migrate`.
- [ ] **Step 5:** Commit `feat: add business review and correction models`.

### Task 2: Notificações por e-mail ao admin

**Files:**
- Create: `app/Notifications/NewBusinessReview.php`, `app/Notifications/NewBusinessCorrection.php`
- Create: `app/Support/AdminNotifier.php`
- Test: `tests/Feature/Reviews/AdminNotificationTest.php`

**Interfaces:**
- Consumes: modelos da Task 1.
- Produces:
  - `NewBusinessReview(BusinessReview $review)` e `NewBusinessCorrection(BusinessCorrection $correction)`: `implements ShouldQueue`, `use Queueable`, `via(): ['mail']`, `toMail()` com assunto "Nova avaliação em {nome do comércio}" / "Correção reportada em {nome do comércio}", trecho do conteúdo e botão para `route('admin.reviews.index')` / `route('admin.corrections.index')`.
  - `AdminNotifier::notify(Notification $notification): void`: envia para `User::where('role', UserRole::SUPER_ADMIN)`; com nenhum admin, não faz nada.

- [ ] **Step 1: Write failing tests**

```php
it('notifies every admin about a new review', function () {
    Notification::fake();
    $admins = User::factory()->count(2)->create(['role' => UserRole::SUPER_ADMIN]);
    User::factory()->create();

    AdminNotifier::notify(new NewBusinessReview(BusinessReview::factory()->create()));

    Notification::assertSentTo($admins, NewBusinessReview::class);
    Notification::assertCount(2);
});

it('does nothing when there is no admin', function () {
    Notification::fake();
    AdminNotifier::notify(new NewBusinessCorrection(BusinessCorrection::factory()->create()));
    Notification::assertNothingSent();
});

it('queues admin notifications', function () {
    expect(new NewBusinessReview(BusinessReview::factory()->create()))->toBeInstanceOf(ShouldQueue::class);
});
```

- [ ] **Step 2:** Rodar → FAIL.
- [ ] **Step 3:** Implementar as duas notificações e o `AdminNotifier`. As rotas `admin.reviews.index`/`admin.corrections.index` nascem nas Tasks 6–7; até lá, `toMail` não é chamado nos testes (Notification::fake).
- [ ] **Step 4:** Rodar → PASS.
- [ ] **Step 5:** Commit `feat: email admins about new reviews and corrections`.

### Task 3: Enviar avaliação (público, com login)

**Files:**
- Create: `app/Http/Controllers/BusinessReviewController.php`
- Modify: `routes/web.php` (dentro do grupo `auth` existente do guia), `app/Providers/AppServiceProvider.php` (rate limiter)
- Test: `tests/Feature/Reviews/SubmitReviewTest.php`

**Interfaces:**
- Consumes: `BusinessReview`, `AdminNotifier`, `NewBusinessReview`.
- Produces: `POST /guia/{business:slug}/avaliar` → `guide.reviews.store`, middleware `auth` + `throttle:business-reviews`. Valida `rating` (required, integer, 1–5) e `comment` (nullable, string, max:1000). Faz `updateOrCreate` por `(business_id, user_id)` com `status = PENDING`, `reviewed_by/at = null`, notifica e redireciona `back()` com `status` = "Obrigado! Sua avaliação foi enviada e aparece depois de aprovada."

- [ ] **Step 1: Write failing tests**

```php
it('stores a pending review and notifies admins', function () { /* login, POST rating 5 + comment; assertDatabaseHas status pending; Notification::assertSentTo(admin, NewBusinessReview::class) */ });
it('requires login to review', function () { /* guest POST → redirect('login'); 0 reviews */ });
it('updates the existing review and sends it back to moderation', function () {
    // review aprovada nota 2 → POST nota 4 → 1 review, rating 4, status pending
    // e Business::approvedReviews()->count() === 0
});
it('validates the rating between 1 and 5', function () { /* rating 0 e 6 → assertSessionHasErrors('rating') */ });
it('returns 404 for businesses that are not published', function () { /* status DRAFT → 404 */ });
```

- [ ] **Step 2:** Rodar → FAIL.
- [ ] **Step 3:** Implementar controller, rota e `RateLimiter::for('business-reviews', fn (Request $r) => Limit::perHour(10)->by($r->user()?->id ?: $r->ip()))`.
- [ ] **Step 4:** Rodar → PASS.
- [ ] **Step 5:** Commit `feat: let signed-in users review businesses`.

### Task 4: Reportar dados errados (público, sem login)

**Files:**
- Create: `app/Http/Controllers/BusinessCorrectionController.php`
- Modify: `routes/web.php` (fora do grupo `auth`), `app/Providers/AppServiceProvider.php`
- Test: `tests/Feature/Reviews/SubmitCorrectionTest.php`

**Interfaces:**
- Produces: `POST /guia/{business:slug}/correcao` → `guide.corrections.store`, `throttle:business-corrections` (5/hora por usuário ou IP). Valida `message` (required, string, min:10, max:2000), `name` (nullable, max:100), `contact` (nullable, max:150). Grava `user_id` (se logado) e `ip_address`, notifica e redireciona `back()->withFragment('dados-corretos')` com `status` = "Obrigado por avisar! Vamos conferir e corrigir."

- [ ] **Step 1: Write failing tests**

```php
it('stores a correction from a guest and notifies admins', function () { /* ... */ });
it('records the user when signed in', function () { /* user_id preenchido; name/contact podem ficar vazios */ });
it('requires a message of at least 10 characters', function () { /* assertSessionHasErrors('message') */ });
it('limits corrections to 5 per hour', function () { /* 6ª requisição → 429 */ });
it('returns 404 for businesses that are not published', function () { /* ... */ });
```

- [ ] **Step 2:** Rodar → FAIL.  **Step 3:** Implementar.  **Step 4:** Rodar → PASS.
- [ ] **Step 5:** Commit `feat: let visitors report wrong business data`.

### Task 5: Página do comércio

**Files:**
- Modify: `app/Http/Controllers/BusinessController.php` (carregar `approvedReviews.user` mais recentes, até 20, `loadAvg`/`loadCount`, e a avaliação do usuário logado como `$myReview`)
- Create: `resources/views/guide/partials/source-notice.blade.php`, `resources/views/guide/partials/reviews.blade.php`, `resources/views/guide/partials/data-check.blade.php`
- Modify: `resources/views/guide/show.blade.php` (incluir os três partials; remover a linha antiga de fonte no rodapé da coluna, que passa para o aviso)
- Test: `tests/Feature/Reviews/BusinessPageReviewsTest.php`

**Interfaces:**
- Consumes: rotas `guide.reviews.store` e `guide.corrections.store`.
- Copy fixa:
  - Aviso (só se `! is_claimed`): "Perfil criado automaticamente a partir de dados públicos da internet ({fonte}). Pode haver informações desatualizadas." A fonte vem da lógica que já existe na view: Prefeitura de Jarinu, Overture Maps ou OpenStreetMap, com o mesmo link.
  - Resumo: estrelas + "4,3 · 12 avaliações" (vírgula decimal, 1 casa); sem aprovadas: "Seja o primeiro a avaliar".
  - Formulário: visitante → botão "Entrar para avaliar" (`route('login')`); logado → estrelas (radios 1–5 acessíveis) + textarea; se já avaliou e está pendente: "Sua avaliação está em análise."
  - Bloco `id="dados-corretos"`: "Estes dados estão corretos?" [Sim] [Não]. Sim (Alpine, sem requisição) → "Obrigado!". Não → abre form (`message`, `name`, `contact`). Com erros de validação, o form já abre aberto.

- [ ] **Step 1: Write failing tests**

```php
it('shows the automatic data notice on unclaimed profiles only', function () { /* assertSee('Perfil criado automaticamente'); claimed → assertDontSee */ });
it('invites the first review when there are none approved', function () { /* pending existe → ainda assertSee('Seja o primeiro a avaliar') */ });
it('shows the average and only approved reviews', function () { /* 5 e 4 aprovadas → assertSee('4,5'), '2 avaliações'; comentário pendente → assertDontSee */ });
it('escapes review comments', function () { /* comment '<script>alert(1)</script>' aprovado → assertDontSee('<script>alert(1)</script>', false) */ });
it('asks guests to sign in to review', function () { /* assertSee('Entrar para avaliar') */ });
it('shows the data check block', function () { /* assertSee('Estes dados estão corretos?') */ });
```

- [ ] **Step 2:** Rodar → FAIL.  **Step 3:** Implementar no visual atual (cards `rounded-3xl bg-white ring-1 ring-black/5`, cores `brand`/`sun`).  **Step 4:** Rodar → PASS e conferir no navegador `http://127.0.0.1:8000/guia/lubricar-auto-center` (desktop e celular).
- [ ] **Step 5:** Commit `feat: show source notice, reviews and data check on business pages`.

### Task 6: Admin — moderação de avaliações

**Files:**
- Create: `app/Http/Controllers/Admin/BusinessReviewController.php`, `resources/views/admin/reviews/index.blade.php`
- Modify: `routes/web.php` (grupo `admin`)
- Test: `tests/Feature/Admin/AdminReviewTest.php`

**Interfaces:**
- Produces: `GET admin/reviews` → `admin.reviews.index` (abas por status com contagem, pendentes primeiro e as mais antigas no topo, 15 por página, como em `Admin\ClassifiedController::index`); `PATCH admin/reviews/{review}/approve` → `admin.reviews.approve`; `PATCH admin/reviews/{review}/reject` → `admin.reviews.reject`. Ambos gravam `reviewed_by`/`reviewed_at`. Aprovar exige `PENDING`; recusar aceita `PENDING` ou `APPROVED`.

- [ ] **Step 1: Write failing tests:** admin vê pendentes; aprovar → `approved` e entra na média; recusar aprovada → sai da média; não admin → 403.
- [ ] **Step 2:** FAIL.  **Step 3:** Implementar.  **Step 4:** PASS.
- [ ] **Step 5:** Commit `feat: admin moderation for business reviews`.

### Task 7: Admin — correções, menu e painel

**Files:**
- Create: `app/Http/Controllers/Admin/BusinessCorrectionController.php`, `resources/views/admin/corrections/index.blade.php`
- Modify: `routes/web.php`, `resources/views/components/admin/sidebar.blade.php` (itens "Avaliações" e "Correções" depois de "Reivindicações"), `app/Http/Controllers/Admin/DashboardController.php` (cards "Avaliações em análise" e "Correções abertas")
- Test: `tests/Feature/Admin/AdminCorrectionTest.php`

**Interfaces:**
- Produces: `GET admin/corrections` → `admin.corrections.index` (abas Abertas/Resolvidas, com link para o comércio e para `admin.businesses.edit`); `PATCH admin/corrections/{correction}/resolve` → `admin.corrections.resolve` (grava `resolved_by`/`resolved_at`).

- [ ] **Step 1: Write failing tests:** lista abertas com mensagem e contato; resolver → `resolved`; não admin → 403; o painel mostra os dois contadores.
- [ ] **Step 2:** FAIL.  **Step 3:** Implementar.  **Step 4:** PASS + `php artisan test` (suíte inteira) + `./vendor/bin/pint --dirty`.
- [ ] **Step 5:** Commit `feat: admin list for reported business data`.
