# Portal de Jarinu

Fundação do portal da cidade de Jarinu, construída com Laravel. Esta etapa entrega a base técnica e visual do projeto: autenticação, papéis de acesso, layout público profissional e shell administrativo.

## Stack

- **PHP 8.2+**
- **Laravel 11**
- **MySQL**
- **Node.js + npm**
- **Vite + Tailwind CSS + Alpine.js**

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- MySQL

## Instalação

1. Instale as dependências PHP:

   ```bash
   composer install
   ```

2. Copie o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```

3. Configure o banco de dados no `.env`. O projeto usa MySQL por padrão:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portal_jarinu
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Gere a chave da aplicação:

   ```bash
   php artisan key:generate
   ```

5. Execute as migrations e seeders:

   ```bash
   php artisan migrate --seed
   ```

6. Instale as dependências front-end:

   ```bash
   npm install
   ```

7. Inicie o ambiente de desenvolvimento:

   ```bash
   npm run dev
   ```

   Em outro terminal, suba a aplicação Laravel:

   ```bash
   php artisan serve
   ```

Para gerar os assets de produção:

```bash
npm run build
```

## Credenciais do super administrador

O seeder cria/atualiza a conta de super administrador com base nas variáveis do `.env`:

```env
ADMIN_NAME=Administrador
ADMIN_EMAIL=admin@portaljarinu.com.br
ADMIN_PASSWORD=
```

**Defina `ADMIN_PASSWORD` com uma senha forte e única antes de executar `php artisan migrate --seed`.** O seeder falha intencionalmente se `ADMIN_PASSWORD` estiver ausente ou vazio, para evitar a criação de uma conta administrativa com credencial padrão conhecida. Nunca use senhas padrão ou previsíveis, especialmente em ambientes compartilhados, de homologação ou públicos. A conta recebe o papel `super_admin`.

## Testes e qualidade

Execute a suíte de testes:

```bash
php artisan test
```

Execute a verificação de estilo PHP com Pint:

```bash
./vendor/bin/pint --test
```

Build de produção:

```bash
npm run build
```

## Estrutura inicial

- `/` — home pública com layout profissional e seções de próximos módulos.
- `/login` e `/register` — autenticação Laravel Breeze alinhada ao layout público.
- `/admin` — shell administrativo protegido por `auth` + middleware `admin`; apenas papéis administrativos acessam.

## Planos futuros e dados geográficos

Os próximos planos incluem guia de empresas, classificados, agenda e história. Para funcionalidades que utilizarem dados do OpenStreetMap, manter atribuição adequada e observar a licença **ODbL** (Open Database License) do OpenStreetMap.
