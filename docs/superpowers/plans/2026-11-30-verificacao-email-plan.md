# Verificação de e-mail — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: superpowers:executing-plans. Steps use checkbox (`- [ ]`) syntax.

**Goal:** Contas novas confirmam o e-mail antes de publicar.
**Architecture:** `MustVerifyEmail` no `User`; middleware `verified` nos grupos de publicação; e-mail pt-BR via `VerifyEmail::toMailUsing`; envio no cadastro protegido por try/catch.
**Tech Stack:** Laravel 11, Breeze, Pest.
**Spec:** `docs/superpowers/specs/2026-11-30-verificacao-email-design.md`

## Global Constraints
- `/profile` continua acessível sem verificação; corrigir dados errados continua sem login.
- Falha de SMTP no cadastro não pode gerar erro 500.

## Review Focus
1. Usuário não verificado em POST de publicação → redireciona para `verification.notice`, sem gravar nada (testes na Task 1).
2. Troca de e-mail no perfil → volta a ser não verificado e recebe um novo link (comportamento do Breeze; teste na Task 1).
3. SMTP fora do ar no cadastro → conta criada, redireciona para a tela de confirmação (teste na Task 2).

### Task 1: Exigir verificação nas rotas de publicação
**Files:** `app/Models/User.php`, `routes/web.php`, `database/migrations/2026_11_30_120000_mark_existing_users_as_verified.php`, `resources/views/guide/partials/reviews.blade.php`; Test: `tests/Feature/Auth/RequireVerifiedEmailTest.php`
- [ ] Testes (devem falhar): não verificado → `businesses.register.create`, `guide.claim.create`, `guide.reviews.store`, `dashboard.classifieds.create`/`store`, `dashboard.businesses.index` redirecionam para `verification.notice` e nada é gravado; `profile.edit` continua 200; um verificado acessa normalmente; a página do comércio mostra "Confirme seu e-mail para avaliar" para não verificados; ao trocar o e-mail no perfil, `email_verified_at` vira null e `VerifyEmail` é enviado.
- [ ] Implementar: `implements MustVerifyEmail`, `verified` nos grupos, migration (`update users set email_verified_at = coalesce(email_verified_at, created_at, now())`), estado na view.
- [ ] Suíte verde. Commit `feat: require a verified email to publish`.

### Task 2: E-mail em português e tela de confirmação
**Files:** `app/Providers/AppServiceProvider.php`, `app/Http/Controllers/Auth/RegisteredUserController.php`, `app/Http/Controllers/Auth/EmailVerificationNotificationController.php`, `resources/views/auth/verify-email.blade.php`; Test: `tests/Feature/Auth/VerificationEmailTest.php`
- [ ] Testes (devem falhar): o cadastro envia `VerifyEmail` e redireciona para `verification.notice`; o e-mail tem o assunto "Confirme seu e-mail no Tem em Jarinu" e o botão "Confirmar e-mail"; a tela mostra o e-mail do usuário e "Reenviar e-mail"; com o envio lançando exceção, o cadastro cria a conta, redireciona para a tela e mostra "Não conseguimos enviar o e-mail agora"; o reenvio com falha mostra a mesma mensagem, sem 500.
- [ ] Implementar.
- [ ] Suíte verde. Commit `feat: portuguese verification email and confirmation screen`.
