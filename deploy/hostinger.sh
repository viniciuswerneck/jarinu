#!/usr/bin/env bash
#
# Publica/atualiza o Tem em Jarinu na Hostinger (hospedagem compartilhada).
# Rode pelo SSH, de dentro da pasta do projeto:
#
#   DOMAIN=tememjarinu.com.br bash deploy/hostinger.sh
#
# Estrutura esperada:
#   ~/domains/<DOMAIN>/tem-em-jarinu/   ← o projeto (git clone ou upload)
#   ~/domains/<DOMAIN>/public_html      ← vira um link para tem-em-jarinu/public
#
set -euo pipefail

cd "$(dirname "$0")/.."
PROJECT_DIR="$(pwd)"
DOMAIN="${DOMAIN:?Informe o domínio: DOMAIN=seudominio.com.br bash deploy/hostinger.sh}"
PUBLIC_HTML="${PUBLIC_HTML:-$HOME/domains/$DOMAIN/public_html}"
PHP="${PHP:-php}"
COMPOSER="${COMPOSER:-composer}"

step() { printf '\n\033[1;32m==> %s\033[0m\n' "$1"; }
fail() { printf '\n\033[1;31mERRO: %s\033[0m\n' "$1" >&2; exit 1; }

[ -f .env ] || fail "crie o .env (copie de .env.example e preencha APP_KEY, APP_URL, DB_*, MAIL_*, ADMIN_*)."
grep -q '^APP_ENV=production' .env || fail "no .env, use APP_ENV=production."
grep -q '^APP_DEBUG=false' .env || fail "no .env, use APP_DEBUG=false."
[ -f public/build/manifest.json ] || fail "falta public/build. Rode 'npm run build' no seu computador e envie a pasta public/build (a Hostinger compartilhada não tem Node)."
[ ! -f public/hot ] || fail "apague public/hot (arquivo do modo de desenvolvimento)."

step "Dependências PHP (sem pacotes de desenvolvimento)"
$COMPOSER install --no-dev --optimize-autoloader --no-interaction

step "Banco de dados"
$PHP artisan migrate --force

step "Link das fotos (storage)"
if [ -L public/storage ] && [ ! -e public/storage ]; then
    echo "Removendo link simbólico quebrado de public/storage"
    rm public/storage
fi
[ -e public/storage ] || $PHP artisan storage:link

step "Caches de produção"
$PHP artisan optimize:clear
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache
$PHP artisan event:cache

step "public_html → $PROJECT_DIR/public"
if [ -L "$PUBLIC_HTML" ]; then
    echo "public_html já é um link: $(readlink "$PUBLIC_HTML")"
else
    if [ -e "$PUBLIC_HTML" ]; then
        BACKUP="$PUBLIC_HTML.antes-$(date +%Y%m%d%H%M%S)"
        echo "Guardando o public_html atual em $BACKUP"
        mv "$PUBLIC_HTML" "$BACKUP"
    fi
    ln -s "$PROJECT_DIR/public" "$PUBLIC_HTML"
fi

step "Pronto"
cat <<MSG
Site publicado em https://$DOMAIN

Primeira publicação? Falta ainda:
  1. $PHP artisan db:seed --force              (admin, categorias e conteúdo real)
  2. $PHP artisan overture:import-businesses   (comércios do Overture)
  3. $PHP artisan guide:reclassify-outros
  4. hPanel → Avançado → Cron Jobs, a cada minuto:
     cd $PROJECT_DIR && $PHP artisan schedule:run >> /dev/null 2>&1
  5. hPanel → SSL: ative o certificado gratuito (o app PWA precisa de HTTPS).
MSG
