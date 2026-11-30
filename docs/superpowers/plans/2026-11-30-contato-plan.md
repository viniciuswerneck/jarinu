# Contato — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: superpowers:executing-plans.

**Goal:** Formulário público de contato, guardado no admin e enviado por e-mail aos admins.
**Spec:** `docs/superpowers/specs/2026-11-30-contato-design.md`

## Review Focus
1. Honeypot preenchido → resposta de sucesso, nada gravado e nada enviado (Task 1).
2. Mensagem com HTML ou links → exibida escapada no admin (Task 2).
3. SMTP fora do ar → mensagem já gravada; o envio fica na fila (Task 1, por construção).

### Task 1: Página pública, modelo e e-mail
- Enums `ContactSubject` e `ContactMessageStatus` (`new`, `answered`); migration e modelo `ContactMessage` (name, email, subject, message, user_id null, ip_address, status, answered_by, answered_at).
- `ContactController@create|store`, `GET|POST /contato` (`contact.create`, `contact.store`), throttle `contact-messages` 5/h por IP.
- `NewContactMessage` (ShouldQueue, tries 3, deleteWhenMissingModels, `replyTo` = e-mail da pessoa) via `AdminNotifier`.
- Testes: grava e notifica; validação; honeypot; limite 429; pré-preenchimento para logado; `replyTo` correto.

### Task 2: Admin, rodapé e páginas
- `Admin\ContactMessageController@index|answer`, view com abas, sidebar "Contatos", card "Contatos novos" no painel.
- Link no rodapé; seeders institucionais com "[fale com a equipe](/contato)".
- Testes: admin lista e marca como respondida; não admin 403; conteúdo escapado; o rodapé tem o link.
