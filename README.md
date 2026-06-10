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

## Deployment

**Recommended:** [Railway](https://railway.app), [Render](https://render.com), or a **VPS** (Nginx + PHP-FPM). Laravel is a long-running PHP app; **Vercel is not ideal** for standard Laravel (no persistent PHP server).

### Railway / Render

1. Push this repo to GitHub.
2. Add a MySQL database service and link `DB_*` env vars (or use `render.yaml`).
3. Set `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`.
4. Build: `composer install --no-dev && npm ci && npm run build`
5. Deploy command runs migrations (see `Procfile` / `render.yaml`).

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
