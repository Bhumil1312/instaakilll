# Instaakilll

Safer, targeted pest control — A Laravel 12 web application for Instaakilll Pesticide.

**Live:** [https://instaakilll.in](https://instaakilll.in)

---

## Table of Contents

1. [Tech Stack](#tech-stack)
2. [For Developers — Local Setup](#for-developers--local-setup)
3. [Project Structure](#project-structure)
4. [Routes](#routes)
5. [Custom Configuration](#custom-configuration)
6. [Git & GitHub](#git--github)
7. [Deployment — GitHub Actions](#deployment--github-actions)
8. [Server Connection (Namecheap)](#server-connection-namecheap)
9. [Server File Structure](#server-file-structure)
10. [Useful Commands](#useful-commands)
11. [Troubleshooting](#troubleshooting)

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 12 |
| PHP | 8.2+ |
| Database | SQLite (local) / MySQL (production) |
| Frontend | Tailwind CSS 4, Vite 7, vanilla JS (modules) |
| Templates | Blade (layouts + components) |
| Queue / Cache | Database driver |
| Hosting | Namecheap cPanel shared hosting + SSH |
| CI/CD | GitHub Actions (auto-deploy on push to `main`) |

---

## For Developers — Local Setup

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js 18+ & npm
- Git

### Step-by-Step

```bash
# 1. Clone the repository
git clone https://github.com/Bhumil1312/instaakilll.git
cd instaakilll

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Environment configuration
# The .env file is already tracked. If starting fresh, copy it:
cp .env .env.backup   # backup existing if any
# Edit .env if needed (DB_CONNECTION=sqlite works out of the box)

# 5. Generate app key (if missing)
php artisan key:generate

# 6. Run database migrations
php artisan migrate

# 7. Start the dev servers (in separate terminals)
php artisan serve
npm run dev
```

Visit **http://localhost:8000** in your browser. Vite will hot-reload CSS changes automatically.

### How the Frontend Works

- **Entry point:** `public/index.php` → boots Laravel
- **Layout:** `resources/views/layouts/app.blade.php` — loads `main.css` and `main.js`
- **CSS:** `public/assets/css/main.css` imports `base.css`, `layout.css`, `home.css`, `products.css`, `about.css`, `contact.css`
- **JS:** `public/assets/js/main.js` (ES module) — handles nav toggle, scroll effects, hero carousel, scroll reveal, tilt cards, particle animation
- **Components:** Header, footer, and sticky CTAs are Blade components in `resources/views/components/`
- **Views:** Each page is a Blade file in `resources/views/` (home, about, products, contact, insights, admin)

### Adding a New Page

1. Create the view: `resources/views/newpage.blade.php`
2. Add a route in `routes/web.php`:
   ```php
   Route::get('/newpage', function () {
       return view('newpage', ['active' => 'home']);
   })->name('newpage');
   ```
3. Add a nav link in `resources/views/components/header.blade.php`
4. If needed, create a CSS file and import it in `main.css`

---

## Project Structure

```
instaakilll/
├── .github/workflows/deploy.yml   # GitHub Actions auto-deploy
├── app/                            # Laravel core (Controllers, Models, Providers)
│   ├── Http/Controllers/
│   ├── Models/
│   └── Providers/
├── bootstrap/                      # Laravel bootstrap & cache
├── config/                         # Configuration files
│   └── contact.php                 # Custom: phone, email, address
├── database/                       # Migrations, factories, seeders
│   ├── migrations/
│   └── seeders/
├── public/                         # Web root (locally) / synced to public_html (server)
│   ├── assets/
│   │   ├── css/                    # All CSS files
│   │   ├── images/                 # SVGs, logos, favicon
│   │   └── js/                     # JS modules (main.js + components)
│   ├── .htaccess
│   └── index.php
├── resources/views/                # Blade templates
│   ├── components/                 # header, footer, sticky-ctas
│   ├── layouts/                    # app.blade.php (main layout)
│   ├── home.blade.php
│   ├── about.blade.php
│   ├── products.blade.php
│   ├── contact.blade.php
│   ├── insights.blade.php
│   └── admin.blade.php
├── routes/                         # Route definitions
│   └── web.php
├── storage/                        # Logs, cache, sessions, compiled views
├── .gitignore
├── .env                            # Environment variables
├── composer.json
├── package.json
└── vite.config.js
```

---

## Routes

| Method | URI | Name | View | Active Nav |
|--------|-----|------|------|------------|
| GET | `/` | `home` | `home` | `home` |
| GET | `/about` | `about` | `about` | `about` |
| GET | `/products` | `products` | `products` | `products` |
| GET | `/contact` | `contact` | `contact` | `contact` |
| GET | `/insights` | `insights` | `insights` | `insights` |
| GET | `/admin-portal` | `admin` | `admin` | — |

All routes are defined in `routes/web.php` as simple closures returning Blade views.

---

## Custom Configuration

`config/contact.php` holds business contact details, accessible globally via `config('contact.xxx')`:

```php
'phone'             => '+91 92745 94339',
'email'             => 'contact@instaakilll.in',
'address'           => 'Gopin Industrial Park, Segva-Sevni Road, Gujarat, India',
'hours'             => 'Mon–Sat · 10:00 am – 6:00 pm',
'whatsapp'          => '919274594339',
'map_coords'        => '21.2235281,73.0665807',
```

Usage in Blade: `{{ config('contact.phone') }}`

---

## Git & GitHub

### Remote

```bash
origin  https://github.com/Bhumil1312/instaakilll.git (push)
```

### .gitignore

The following are excluded from version control:

| Entry | Reason |
|-------|--------|
| `/vendor` | PHP dependencies (Composer) |
| `/node_modules` | JS dependencies (npm) |
| `.env` | Environment secrets (DB, keys, etc.) |
| `.env.backup`, `.env.production` | Environment backups |
| `storage/framework/cache/data/*` | Cached data |
| `storage/framework/sessions/*` | Session files |
| `storage/framework/views/*` | Compiled Blade templates |
| `storage/app/*` | User uploaded files |
| `bootstrap/cache/*.php` | Laravel cached config |
| `public/hot` | Vite hot-reload file |
| `public/storage` | Storage symlink |
| `Homestead.yaml`, `.homestead` | Laravel Homestead |
| `npm-debug.log`, `yarn-error.log` | Package manager logs |
| `Thumbs.db`, `.DS_Store` | OS junk files |

### Workflow

```bash
# Make changes, then:
git add .
git commit -m "Description of what you changed"
git push         # Triggers auto-deploy to production
```

---

## Deployment — GitHub Actions

### How it Works

Every push to the `main` branch automatically deploys to the Namecheap server.

**Workflow file:** `.github/workflows/deploy.yml`

**Trigger:** `push` to `main`

**Steps:**

1. GitHub Actions spins up an Ubuntu runner
2. It connects to the server via SSH using the private key
3. On the server, it runs:
   ```
   cd /home/instdops/instaakilll
   git pull origin main                          # Get latest code
   composer install --no-dev --no-interaction     # Install PHP deps (no dev)
   rsync -a --delete public/ ~/public_html/      # Sync public/ to web root
   php artisan migrate --force                   # Run DB migrations
   php artisan config:cache                      # Cache config
   php artisan route:cache                       # Cache routes
   php artisan view:cache                        # Cache views
   php artisan storage:link                      # Create storage symlink
   chmod -R 775 storage bootstrap/cache          # Fix permissions
   ```

### GitHub Repository Secrets

These secrets must be configured in the GitHub repo:

| Secret | Value |
|--------|-------|
| `SSH_HOST` | `209.74.67.176` |
| `SSH_USERNAME` | `instdops` |
| `SSH_PORT` | `21098` |
| `SSH_PRIVATE_KEY` | Content of the private SSH key (`instdops-key`) |

**To add secrets:** GitHub repo → Settings → Secrets and variables → Actions → New repository secret

---

## Server Connection (Namecheap)

### Via PuTTY (Windows)

1. Open **PuTTY**
2. **Host Name:** `209.74.67.176`
3. **Port:** `21098`
4. **Connection type:** SSH
5. Navigate to **Connection → SSH → Auth → Credentials**
6. **Private key file:** Browse and select the `.ppk` file (convert your key with PuTTYgen if needed)
7. Click **Open**
8. Login as: `instdops`

**Pasting in PuTTY:** Right-click anywhere in the terminal window.

### Via Command Line (PowerShell / Git Bash)

```bash
ssh instdops@209.74.67.176 -p 21098 -i ~/.ssh/instdops-key
```

### Via cPanel (Web)

1. Visit: `http://209.74.67.176/cpanel`
2. Login with your cPanel credentials
3. Use for:
   - **SSH Access** — Import / manage SSH keys
   - **File Manager** — Browse files without SSH
   - **Databases** — phpMyAdmin, create/ manage MySQL databases
   - **PHP Composer** — Install/ update Composer packages (alternative to CLI)

---

## Server File Structure

```
/home/instdops/
├── instaakilll/              ← Full Laravel project (Git repository)
│   ├── .git/
│   ├── .github/workflows/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/               ← Contains index.php, .htaccess, assets/
│   ├── resources/views/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env                  ← Production environment config
│   └── ... (all Laravel files)
│
└── public_html/              ← Web root (Apache serves from here)
    ├── index.php             ← Synced from instaakilll/public/index.php
    ├── .htaccess             ← Synced from instaakilll/public/.htaccess
    └── assets/               ← Synced from instaakilll/public/assets/
        ├── css/
        ├── images/
        └── js/
```

> **Important:** The `public/` folder inside the repo is **not** the web root on the server. The `index.php` in `public_html/` looks one level up for the Laravel project by checking `../vendor/autoload.php` first, then falling back to `../instaakilll/`. The deploy workflow syncs `public/` → `public_html/` automatically.

---

## Useful Commands

### Development (Local)

```bash
php artisan serve                 # Start Laravel dev server (port 8000)
npm run dev                       # Start Vite dev server + hot reload
npm run build                     # Build assets for production
php artisan migrate               # Run pending migrations
php artisan migrate:fresh         # Drop all tables & re-run migrations
php artisan tinker                # Laravel interactive shell
php artisan make:controller Xxx   # Create a controller
php artisan make:model Xxx        # Create a model
```

### Production (Server via SSH)

```bash
php artisan migrate --force       # Run migrations (no confirmation)
php artisan config:cache          # Cache config (faster)
php artisan route:cache           # Cache routes (faster)
php artisan view:cache            # Cache compiled Blade templates
php artisan optimize:clear        # Clear ALL caches (undo above)
php artisan storage:link          # Create public/storage → storage/app/public symlink

# Sync public/ to web root manually
rsync -a --delete public/ ~/public_html/

# Fix permissions
chmod -R 775 storage bootstrap/cache

# Composer
/home/instdops/bin/composer install --no-dev --no-interaction --prefer-dist
/home/instdops/bin/composer update --no-dev
```

---

## Troubleshooting

### Deploy Fails in GitHub Actions

1. Go to GitHub repo → **Actions** tab
2. Click the failed workflow run
3. Expand the failed step to see the SSH output
4. Common causes:
   - SSH key expired or removed from cPanel → Re-add in **cPanel → SSH Access**
   - Server disk full → `df -h`
   - Git conflict → SSH in and `git status` / `git pull` manually

### 500 Server Error

```bash
# On the server, check the Laravel log:
cat /home/instdops/instaakilll/storage/logs/laravel.log
```

Common causes:
- Missing `.env` configuration (DB credentials, APP_KEY)
- Permissions issue → `chmod -R 775 storage bootstrap/cache`
- Composer dependencies not installed → Run `composer install --no-dev`

### CSS / JS Changes Not Reflecting on Live Site

The web root (`public_html/`) is separate from the repo's `public/` folder. The deploy script syncs them, but if you manually SSH in:

```bash
rsync -a --delete /home/instdops/instaakilll/public/ /home/instdops/public_html/
```

Also clear your browser cache (Ctrl+F5 / Cmd+Shift+R).

### White Screen / 404 on Pages

```bash
# Clear all Laravel caches
php artisan optimize:clear

# If 404, re-cache routes
php artisan route:cache
```

### Git Pull Fails / Authentication Error

```bash
# Check the remote URL
git remote -v

# If using HTTPS and token expired, update the URL:
git remote set-url origin https://Bhumil1312:YOUR_NEW_TOKEN@github.com/Bhumil1312/instaakilll.git

# If using SSH and key not working:
ssh -T git@github.com   # Test connection
```

### Composer Not Found

On the server, Composer is installed in the user's home directory:

```bash
export PATH="$HOME/bin:$PATH"
/home/instdops/bin/composer --version
```

Add to `~/.bashrc` to make it permanent:
```bash
echo 'export PATH="$HOME/bin:$PATH"' >> ~/.bashrc
source ~/.bashrc
```

### Database / Migration Errors

```bash
# Check database connection
php artisan db:show

# Check .env database settings
cat .env | grep DB_

# Run migrations with verbose output
php artisan migrate --force -vvv
```

### Permission Denied (Storage / Cache)

```bash
chmod -R 775 /home/instdops/instaakilll/storage
chmod -R 775 /home/instdops/instaakilll/bootstrap/cache
```

### Changes Still Not Working?

- Check if the file is in `.gitignore` and was never committed
- Check if you pushed: `git log origin/main` should show your commit
- Check if deploy ran: GitHub → Actions tab → latest run
- SSH in and verify the file exists:
  ```bash
  ls -la /home/instdops/instaakilll/public/assets/css/layout.css
  ls -la /home/instdops/public_html/assets/css/layout.css
  ```
- Compare local and server files:
  ```bash
  diff /home/instdops/instaakilll/public/assets/css/layout.css /home/instdops/public_html/assets/css/layout.css
  ```
