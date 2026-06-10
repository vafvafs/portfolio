# Personal Portfolio (Laravel + Blade + Tailwind)

A database-driven developer portfolio with projects, skills, experience timeline, a contact form, and an **AI chat assistant** that answers questions about you.

## Stack

- **Backend:** Laravel 13
- **Frontend:** Blade + Tailwind CSS v4 (Vite)
- **Database:** MySQL (SQLite supported for local quick start)

## Local setup (XAMPP)

### 1. Create MySQL database

In phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Configure environment

Copy `.env.example` to `.env` if needed, then set:

```env
APP_NAME="Your Portfolio"
APP_URL=http://localhost/portfolio/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=
```

Generate an app key if missing:

```bash
php artisan key:generate
```

### 3. Install dependencies

```bash
composer install
npm install
npm run build
```

### 4. Migrate and seed demo content

```bash
php artisan migrate:fresh --seed
```

### 5. Run the app

**Option A — XAMPP Apache:** Point your vhost or visit  
`http://localhost/portfolio/public`

**Option B — Artisan dev server:**

```bash
php artisan serve
npm run dev
```

Open `http://127.0.0.1:8000`.

## Customize your content

Edit seeded data or update rows directly:

| Table | What to change |
|-------|----------------|
| `profiles` | Name, headline, bio, email, social links |
| `projects` | Portfolio pieces |
| `skills` | Skill bars by category |
| `experiences` | Work history |
| `contact_messages` | Inbox from the contact form |

Re-seed anytime (wipes data):

```bash
php artisan migrate:fresh --seed
```

## AI chat assistant

A floating chat widget answers questions about you using your portfolio data (profile, projects, skills, experience).

### Free AI (recommended)

1. Sign up at [Groq Console](https://console.groq.com/keys) (free tier).
2. Add to `.env`:

```env
AI_PROVIDER=groq
GROQ_API_KEY=gsk_your_key_here
```

3. Restart the server: `php artisan config:clear`

**Alternative:** [Google Gemini](https://aistudio.google.com/apikey) free API:

```env
AI_PROVIDER=gemini
GEMINI_API_KEY=your_key_here
```

### Offline mode (no API key)

Works out of the box with basic answers from your database. Set `AI_PROVIDER=local` or leave API keys empty.

The AI reads live data from MySQL — when you update your profile or projects, chat answers update automatically.

## Deploy on Railway (recommended)

Railway fits this project: PHP + MySQL + contact form + AI chat.

### Step 1 — Push code to GitHub

```bash
git init
git add .
git commit -m "Portfolio ready for Railway"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/portfolio.git
git push -u origin main
```

### Step 2 — Create Railway project

1. Go to [railway.app](https://railway.app) and sign in with GitHub.
2. Click **New Project** → **Deploy from GitHub repo**.
3. Select your `portfolio` repository.

Railway reads `railway.toml` and runs:

- **Build:** `composer install`, `npm ci`, `npm run build`
- **Start:** migrations + `php artisan serve`

### Step 3 — Add MySQL database

1. In your Railway project, click **+ New** → **Database** → **MySQL**.
2. Wait until the MySQL service shows **Active**.

### Step 4 — Link database to your web service

1. Click your **web service** (the Laravel app, not MySQL).
2. Open **Variables** → **New variable** → **Add variable reference** (or raw vars):

| Variable | Value in Railway |
|----------|------------------|
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `${{MySQL.MYSQLHOST}}` |
| `DB_PORT` | `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |

Replace `MySQL` with your MySQL service name if you renamed it.

### Step 5 — Set app environment variables

On the **web service** → **Variables**, add:

| Variable | Value |
|----------|--------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Run locally: `php artisan key:generate --show` and paste |
| `APP_URL` | `https://${{RAILWAY_PUBLIC_DOMAIN}}` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `file` (set automatically by `scripts/railway-start.sh` if omitted) |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |
| `AI_PROVIDER` | `groq` |
| `GROQ_API_KEY` | your Groq key |

### Step 6 — Public URL

1. Web service → **Settings** → **Networking** → **Generate domain**.
2. Railway redeploys; open the `*.up.railway.app` URL.

### Step 7 — Seed your portfolio data (first time only)

1. Web service → **Settings** → open **Railway Shell** (or use CLI).
2. Run:

```bash
php artisan db:seed --force
```

Your site should now show your profile, projects, and skills.

### Troubleshooting

| Problem | Fix |
|---------|-----|
| Build fails during "Build image" | Push the latest code (working root `Dockerfile` for Railway). In Railway → service **Settings** → set builder to **Dockerfile** if needed. |
| Healthcheck failure | **Remove** any custom start command in Railway → **Settings** → **Deploy** → **Custom Start Command** (leave empty). The `Dockerfile` / `railway.toml` runs `bash scripts/railway-start.sh`. Confirm `APP_KEY` and all `DB_*` vars are set. |
| 500 error | Check **Deploy logs**. Common causes: missing `APP_KEY`, empty `profiles` table, or `SESSION_DRIVER=database` without a `sessions` table. The start script forces `file` session/cache drivers. Run `php artisan db:seed --force` in Railway shell if needed. |
| Empty site / 404 profile | Run `php artisan db:seed --force` in Railway shell |
| Chat not working | Add `GROQ_API_KEY` in Variables |
| CSS missing | Build must finish `npm run build` — check build logs |
| DB connection failed | Verify `DB_*` vars reference the MySQL service name |

### Railway CLI (optional)

```bash
npm i -g @railway/cli
railway login
railway link
railway up
railway run php artisan db:seed --force
```

## Other deployment options

**Render** (Docker) or a **VPS** also work. **Vercel is not suitable** for this Laravel + MySQL app without a full rewrite.

### VPS (summary)

- Nginx document root → `public/`
- PHP 8.2+, Composer, Node (build assets once)
- `php artisan migrate --force`
- Queue/cron optional for mail notifications

## Project structure

```
app/Http/Controllers/PortfolioController.php  # Home + project detail
app/Http/Controllers/ContactController.php    # Contact form
resources/views/portfolio/                    # Page sections
database/seeders/PortfolioSeeder.php          # Demo content
```

## License

MIT — customize freely for your personal site.
