# Painel do admin: fila de pendências — Plano de implementação

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** O `/admin` passa a mostrar uma fila "Esperando você" com as pendências do público. O menu lateral ganha selos com contagens, e as ações Ver/Editar/Apagar viram botões com ícone.

**Architecture:** Uma classe `App\Support\AdminPendingQueue`, registrada como `scoped` no container, calcula as contagens e os itens uma vez por requisição. O painel (`DashboardController`) e o menu (`x-admin.sidebar`) a consomem. As listas de moderação ganham âncoras por item. Um componente Blade `x-admin.action-button` padroniza Ver, Editar e Apagar.

**Tech Stack:** Laravel 12, Blade, Tailwind (Vite), Alpine (menu), Pest.

**Spec:** `docs/superpowers/specs/2026-11-30-admin-pending-queue-design.md`

## Global Constraints

- Os textos da interface ficam em português (pt-BR), no mesmo visual do admin atual (slate/brand, `rounded-2xl`, `shadow-sm`).
- A fila tem no máximo **10 itens**, do mais antigo para o mais novo. Acima disso, mostra "e mais N".
- O estado vazio mostra o texto exato **"Tudo em dia ✓"** e, abaixo, "Nenhuma pendência do público."
- O título da fila é **"Esperando você"**.
- As âncoras são `claim-{id}`, `review-{id}`, `correction-{id}`, `contact-{id}` e `classified-{id}`.
- Não usar cache externo nem fila: só consultas simples, porque a hospedagem é compartilhada.
- "Publicar", "Aprovar", "Recusar" e "Marcar respondida" continuam com texto. Só Ver, Editar e Apagar viram ícone.
- Mensagens longas são truncadas em ~60 caracteres (`Str::limit($text, 60)`).

## Review Focus

- **Pendente sem empresa/usuário:** reivindicação de "empresa nova" (`is_new_business`, `business` nulo), contato de visitante sem conta (`user` nulo) ou correção anônima. A linha deve ser montada sem erro. → teste na Task 1.
- **Reivindicação pendente antiga com muitas resolvidas mais novas:** hoje a lista mostra as mais recentes primeiro, então a âncora cairia em outra página. As pendentes devem vir primeiro, das mais antigas para as mais novas. → teste na Task 2.
- **Texto com HTML/aspas no nome ou na mensagem:** deve ser escapado na fila (Blade `{{ }}`). → teste na Task 3.
- **Menu recolhido com pendências:** o número fica escondido, mas o ponto continua visível. → teste na Task 4.
- **Apagar com ícone sem rótulo legível:** sem `aria-label`, quem usa leitor de tela não sabe o que vai apagar. → teste na Task 5.

---

### Task 1: `AdminPendingQueue`

**Files:**
- Create: `app/Support/AdminPendingQueue.php`
- Modify: `app/Providers/AppServiceProvider.php` (`register`: `$this->app->scoped(AdminPendingQueue::class)`)
- Test: `tests/Feature/Admin/AdminPendingQueueTest.php`

**Interfaces:**
- Produces:
  - `AdminPendingQueue::counts(): array<string,int>`: chaves fixas, nesta ordem: `claims`, `reviews`, `corrections`, `contacts`, `classifieds`. Pendente quer dizer: `BusinessClaimStatus::PENDING`, `BusinessReviewStatus::PENDING`, `BusinessCorrectionStatus::PENDING`, `ContactMessageStatus::NEW` e `ClassifiedStatus::PENDING`. É memoizado na instância.
  - `AdminPendingQueue::total(): int`, a soma de `counts()`.
  - `AdminPendingQueue::items(int $limit = 10): Illuminate\Support\Collection`: cada item é um array `{type: string, title: string, detail: ?string, waiting_since: Carbon, url: string}`, ordenado por `waiting_since` crescente. `type` é uma das 5 chaves acima. `waiting_since` é `created_at` para claims, corrections e contacts, e `updated_at` para reviews e classifieds, igual à ordenação das listas atuais. A `url` é `route('admin.<x>.index').'#<anchor>'` (claims: `admin.claims.index`; contatos: `admin.contacts.index` etc.).
  - Para montar os itens, busque no máximo `$limit` itens de cada tipo (`oldest(...)->limit($limit)`, com eager load), junte, ordene e corte em `$limit`.
- Textos de `title`:
  - claim: `"{responsible_name} reivindica {business->name}"`, ou `"{responsible_name} cadastra empresa nova"` quando `business` é nulo.
  - review: `"Avaliação {rating}★ de {user->name} — {business->name}"`.
  - correction: `"Correção em {business->name}"`, com `detail` = mensagem truncada.
  - contact: `"Contato de {name}"`, com `detail` = mensagem truncada.
  - classified: `"Classificado: {title}"`, com `detail` = `user?->name`.

- [ ] **Step 1: Write the failing tests**

```php
it('counts pending items by type', function () {
    BusinessReview::factory()->count(2)->create(['status' => BusinessReviewStatus::PENDING]);
    BusinessReview::factory()->create(['status' => BusinessReviewStatus::APPROVED]);
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]);

    expect(app(AdminPendingQueue::class)->counts())->toBe([
        'claims' => 0, 'reviews' => 2, 'corrections' => 0, 'contacts' => 1, 'classifieds' => 0,
    ])->and(app(AdminPendingQueue::class)->total())->toBe(3);
});

it('lists pending items oldest first, mixed across types, capped at the limit', function () {
    $this->travelTo(now()->subDays(3));
    $contact = ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]);
    $this->travelBack();
    $review = BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING]);
    ContactMessage::factory()->count(12)->create(['status' => ContactMessageStatus::NEW]);

    $items = app(AdminPendingQueue::class)->items();

    expect($items)->toHaveCount(10)
        ->and($items->first()['type'])->toBe('contacts')
        ->and($items->first()['url'])->toBe(route('admin.contacts.index').'#contact-'.$contact->id);
});

it('builds rows for pending items without business or user', function () {
    BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING, 'business_id' => null, 'is_new_business' => true, 'responsible_name' => 'Ana']);
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW, 'user_id' => null, 'name' => 'Visitante']);

    $titles = app(AdminPendingQueue::class)->items()->pluck('title');

    expect($titles)->toContain('Ana cadastra empresa nova')->toContain('Contato de Visitante');
});
```

(Ajuste os nomes de factory e os atributos obrigatórios ao que já existe em `database/factories/`. Se `business_id` de claims não aceitar nulo, monte o caso de "empresa nova" do jeito que `BusinessClaimTest` monta.)

- [ ] **Step 2:** Run `php artisan test --filter=AdminPendingQueueTest`. Esperado: FAIL (classe inexistente).
- [ ] **Step 3:** Implement `AdminPendingQueue` and the `scoped` binding.
- [ ] **Step 4:** Run `php artisan test --filter=AdminPendingQueueTest`. Esperado: PASS.
- [ ] **Step 5:** Commit `feat: add admin pending queue service`.

### Task 2: Âncoras nas listas de moderação + reivindicações pendentes primeiro

**Files:**
- Modify: `resources/views/admin/claims/index.blade.php:44` (`<tr ... id="claim-{{ $claim->id }}">`)
- Modify: `resources/views/admin/reviews/index.blade.php:32` (`<li id="review-…">`)
- Modify: `resources/views/admin/corrections/index.blade.php` (elemento da linha em `@forelse ($corrections …)`, `id="correction-…"`)
- Modify: `resources/views/admin/contacts/index.blade.php` (linha de `@forelse ($messages …)`, `id="contact-…"`)
- Modify: `resources/views/admin/classifieds/index.blade.php:39` (`<article id="classified-…">`)
- Modify: `app/Http/Controllers/Admin/BusinessClaimController.php:19-22`: ordenar com as pendentes primeiro e, entre elas, da mais antiga para a mais nova; as resolvidas vêm depois, das mais recentes para as mais antigas (`orderByRaw("status = 'pending' desc")`, depois `CASE` ou `orderBy` conforme o status). A paginação de 20 continua.
- Add `scroll-mt-24` em cada elemento com âncora, para o topo fixo não cobrir a linha.
- Test: `tests/Feature/Admin/AdminPendingQueueTest.php`

**Interfaces:**
- Consumes: os formatos de âncora da Task 1.

- [ ] **Step 1: Write the failing tests**

```php
it('anchors each moderation row so the queue can link to it', function (string $route, Closure $make, string $prefix) {
    $item = $make();
    $this->actingAs(pendingAdmin())->get(route($route))->assertSee('id="'.$prefix.'-'.$item->id.'"', false);
})->with([
    ['admin.claims.index', fn () => BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING]), 'claim'],
    ['admin.reviews.index', fn () => BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING]), 'review'],
    ['admin.corrections.index', fn () => BusinessCorrection::factory()->create(['status' => BusinessCorrectionStatus::PENDING]), 'correction'],
    ['admin.contacts.index', fn () => ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]), 'contact'],
    ['admin.classifieds.index', fn () => Classified::factory()->create(['status' => ClassifiedStatus::PENDING]), 'classified'],
]);

it('shows an old pending claim on the first page ahead of newer resolved ones', function () {
    $this->travelTo(now()->subMonth());
    $old = BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING]);
    $this->travelBack();
    BusinessClaim::factory()->count(25)->create(['status' => BusinessClaimStatus::REJECTED]);

    $this->actingAs(pendingAdmin())->get(route('admin.claims.index'))->assertSee('id="claim-'.$old->id.'"', false);
});
```

(`pendingAdmin()` é um helper no topo do arquivo de teste que cria um `User` com `role` `UserRole::SUPER_ADMIN`, como o `businessAdmin()` de `BusinessManagementTest`.)

- [ ] **Step 2:** Run `php artisan test --filter=AdminPendingQueueTest`. Esperado: os novos falham.
- [ ] **Step 3:** Add the `id`s and change the claims ordering.
- [ ] **Step 4:** Run `php artisan test --filter="AdminPendingQueueTest|BusinessClaim"`. Esperado: PASS.
- [ ] **Step 5:** Commit `feat: anchor moderation rows and list pending claims first`.

### Task 3: Novo painel `/admin`

**Files:**
- Modify: `app/Http/Controllers/Admin/DashboardController.php`: injetar `AdminPendingQueue`. A view recebe `counts`, `total`, `items` (via `items(10)`) e `totals`.
- `totals` traz 4 itens, cada um `{label, value, url}`, nesta ordem:
  1. Empresas publicadas: `Business` `PUBLISHED`, em `admin.businesses.index`.
  2. Usuários: total de `User`, em `admin.users.index`.
  3. Classificados ativos: `Classified` `PUBLISHED`, em `admin.classifieds.index?status=published`.
  4. Eventos futuros: `Event` com `starts_at >= now()`, em `admin.events.index`.
- Modify: `resources/views/admin/dashboard.blade.php`: reescrever com estas seções:
  - **Cabeçalho:** "Painel Administrativo", subtítulo curto, sem o selo "Controle total".
  - **"Esperando você ({total})":**
    - Acima da lista, cinco contadores pequenos, cada um link para a lista do tipo: Reivindicações, Avaliações, Correções, Contatos, Classificados. O contador fica destacado (âmbar) quando é maior que 0.
    - Abaixo, a lista de `items`: ícone do tipo, `title`, `detail` (se houver), `waiting_since->diffForHumans()` (locale pt_BR) e o botão Ver (`x-admin.action-button` da Task 5; até a Task 5, use um link "Ver").
    - Se `total > count(items)`, mostrar "e mais {total - count} pendências" (sem link próprio, porque os contadores já levam às listas).
    - Se `total === 0`, mostrar o bloco "Tudo em dia ✓" / "Nenhuma pendência do público.".
  - **Rodapé "Portal em números":** os 4 `totals` numa linha discreta (texto pequeno, slate).
  - Remover a seção "Áreas de gestão".
- Os ícones de tipo reaproveitam os paths do menu: claims = `business`, reviews = `star`, corrections = `flag`, contacts = `envelope`, classifieds = `classifieds`. Extraia o `match` de ícones de `resources/views/components/admin/sidebar.blade.php` para um componente `resources/views/components/admin/icon.blade.php` (`<x-admin.icon name="star" class="h-5 w-5" />`) e use-o nos dois lugares.
- Confira se `diffForHumans` sai em português (`config('app.locale')`). Se não sair, use `->locale('pt_BR')`.
- Test: `tests/Feature/Admin/AdminDashboardTest.php`. Atualize o primeiro teste, porque "Usuários" e "Classificados" continuam aparecendo nos contadores e no menu. Acrescente:

```php
it('shows the pending queue with links to each item', function () {
    $review = BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING, 'rating' => 4]);

    $this->actingAs(dashboardAdmin())->get('/admin')
        ->assertSee('Esperando você (1)')
        ->assertSee('Avaliação 4★')
        ->assertSee(route('admin.reviews.index').'#review-'.$review->id, false)
        ->assertDontSee('Áreas de gestão');
});

it('says everything is up to date when nothing is pending', function () {
    $this->actingAs(dashboardAdmin())->get('/admin')->assertSee('Tudo em dia ✓')->assertSee('Nenhuma pendência do público.');
});

it('tells how many more are pending beyond the first ten', function () {
    ContactMessage::factory()->count(13)->create(['status' => ContactMessageStatus::NEW]);
    $this->actingAs(dashboardAdmin())->get('/admin')->assertSee('e mais 3 pendências');
});

it('escapes user text in the queue', function () {
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW, 'name' => '<script>x</script>']);
    $this->actingAs(dashboardAdmin())->get('/admin')->assertDontSee('<script>x</script>', false)->assertSee('&lt;script&gt;', false);
});
```

- [ ] **Step 1:** Write the tests above; run `php artisan test --filter=AdminDashboardTest`. Esperado: FAIL.
- [ ] **Step 2:** Extract `x-admin.icon` (sem mudar o visual do menu) and rewrite the controller and the view.
- [ ] **Step 3:** Run `php artisan test --filter=AdminDashboardTest`. Esperado: PASS.
- [ ] **Step 4:** Commit `feat: turn the admin dashboard into a pending queue`.

### Task 4: Selos de pendência no menu lateral

**Files:**
- Modify: `resources/views/components/admin/sidebar.blade.php`:
  - Resolver `app(AdminPendingQueue::class)->counts()` no `@php` e adicionar `'badge' => $counts['<key>']` aos itens Reivindicações (`claims`), Avaliações (`reviews`), Correções (`corrections`), Contatos (`contacts`) e Classificados (`classifieds`).
  - Com o menu aberto e `badge > 0`, mostrar um selo arredondado à direita com o número (`ml-auto`, âmbar) e `aria-label="{n} pendentes"`.
  - Com o menu recolhido (`collapsed`), esconder o número e mostrar um ponto âmbar no canto do ícone (`data-pending-dot`).
  - O `title` do link passa a ser `"{label} ({n} pendentes)"` quando `badge > 0`.
- Test: `tests/Feature/Admin/AdminDashboardTest.php`

```php
it('shows pending counts in the sidebar on any admin page', function () {
    BusinessCorrection::factory()->count(2)->create(['status' => BusinessCorrectionStatus::PENDING]);

    $this->actingAs(dashboardAdmin())->get(route('admin.categories.index'))
        ->assertSee('title="Correções (2 pendentes)"', false)
        ->assertSee('aria-label="2 pendentes"', false)
        ->assertSee('data-pending-dot', false);
});

it('shows no badge when nothing is pending', function () {
    $this->actingAs(dashboardAdmin())->get('/admin')->assertDontSee('pendentes"', false)->assertDontSee('data-pending-dot', false);
});
```

- [ ] **Step 1:** Write the tests; run them. Esperado: FAIL.
- [ ] **Step 2:** Implement the badges.
- [ ] **Step 3:** Run `php artisan test --filter=AdminDashboardTest`. Esperado: PASS.
- [ ] **Step 4:** Commit `feat: show pending counts in the admin sidebar`.

### Task 5: Botões com ícone para Ver / Editar / Apagar

**Files:**
- Create: `resources/views/components/admin/action-button.blade.php`
- Modify (trocar os links e botões de texto Ver/Editar/Apagar pelo componente):
  - `resources/views/admin/businesses/index.blade.php:128-141`
  - `resources/views/admin/categories/index.blade.php:62-66`
  - `resources/views/admin/events/index.blade.php:55-56`
  - `resources/views/admin/pages/index.blade.php:54-55`
  - `resources/views/admin/users/index.blade.php:74-79`
  - `resources/views/admin/contacts/index.blade.php:57`
  - `resources/views/admin/classifieds/index.blade.php:99` (apagar)
  - `resources/views/admin/dashboard.blade.php` (o Ver da fila)
- Modify: `resources/views/admin/businesses/edit.blade.php`. Nos botões "Ver no guia" e "Apagar empresa", acrescentar `<x-admin.icon>` ao lado do texto, sem tirar o texto.
- Test: `tests/Feature/Admin/AdminActionButtonTest.php`

**Interfaces:**
- Produces: `<x-admin.action-button type="view|edit|delete" :href="…" label="…" />`. Para apagar: `<x-admin.action-button type="delete" :action="route(...)" label="Apagar {nome}" confirm="Apagar esta empresa? Não dá para desfazer." />`, que renderiza um `<form method="POST">` com `@csrf` e `@method('DELETE')` e um `<button>`, com `onsubmit="return confirm(...)"` usando a mensagem atual de cada tela. Slot opcional para campos extras (por exemplo, o `from=edit`).
- Ícones:
  - `view`: olho (heroicons outline `eye`).
  - `edit`: lápis (`pencil-square`).
  - `delete`: lixeira (`trash`), em vermelho.
- Botão quadrado (`h-9 w-9 inline-flex items-center justify-center rounded-md`), com hover, `focus-visible:ring-2` e `title` + `aria-label` = `label`.
- Os ícones `eye`, `pencil-square` e `trash` são acrescentados ao `x-admin.icon` da Task 3.

```php
it('renders view, edit and delete as labelled icon buttons', function () {
    $business = Business::factory()->create(['name' => 'Padaria Sol', 'is_claimed' => false]);

    $html = $this->actingAs(actionAdmin())->get(route('admin.businesses.index'))->getContent();

    expect($html)->toContain('aria-label="Editar Padaria Sol"')
        ->and($html)->toContain('aria-label="Apagar Padaria Sol"')
        ->and($html)->toContain("return confirm('Apagar esta empresa? Não dá para desfazer.')")
        ->and($html)->not->toContain('>Editar</a>');
});

it('still deletes through the icon button', function () {
    $business = Business::factory()->create(['is_claimed' => false]);
    $this->actingAs(actionAdmin())->delete(route('admin.businesses.destroy', $business))->assertRedirect();
    expect(Business::find($business->id))->toBeNull();
});
```

- [ ] **Step 1:** Write the tests; run `php artisan test --filter=AdminActionButtonTest`. Esperado: FAIL.
- [ ] **Step 2:** Create the component and swap it in every file listed.
- [ ] **Step 3:** Run `php artisan test`. Esperado: tudo PASS. Os testes que procuravam texto como `>Apagar<` devem ser ajustados para o `aria-label`.
- [ ] **Step 4:** Commit `feat: use icon buttons for view, edit and delete in the admin`.

### Task 6: CSS, verificação visual

- [ ] **Step 1:** Run `npm run build`. As classes âmbar, `scroll-mt-24`, `h-9 w-9` e outras podem não estar no CSS publicado. Esperado: build OK e `public/build/manifest.json` atualizado. (`public/build` é gitignored, então não há o que commitar.)
- [ ] **Step 2:** Run `php artisan test`. Esperado: tudo PASS.
- [ ] **Step 3:** Abrir `/admin` localmente, com e sem pendências (seed de 1 de cada tipo), em largura de desktop e de celular (375px), e com o menu recolhido. Conferir a fila, o estado vazio, os selos, o ponto no menu recolhido, os botões com ícone e se o link **Ver** cai na linha certa da lista.
- [ ] **Step 4:** Não publicar sem o usuário pedir. A publicação segue a memória "Hostinger SSH": copiar os arquivos alterados mais `public/build` para `public/` **e** `public_html/`, e depois refazer os caches.
