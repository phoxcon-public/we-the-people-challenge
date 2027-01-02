# Production deployment ebong update guide

Ei guide-ta `wethepeoplechallenge.com`-e chola Laravel application update korar jonno.

## Server setup

- Project directory: `~/applications/we-the-people-challenge`
- Git branch: `main`
- Web server: Nginx + PHP 8.3-FPM
- Runtime: PHP 8.3+, Composer 2, Node.js 22
- Production URL: `https://wethepeoplechallenge.com`

Server-er `.env` file shudhu server-e rakhben. Eta Git-e commit korben na ba update-er shomoy overwrite korben na. Production-e `APP_DEBUG=false` thakte hobe.

## Prothom Git-based deployment-er age

Current server-e kichu project file age `scp` diye copy kora hoyechilo. Local changes GitHub-e commit/push na kora porjonto segulo `git pull`-e ashbe na.

1. Local PC-te intended changes commit kore `main` branch-e push korun.
2. Server-e `git status --short` chalan.
3. Server working tree-te uncommitted changes thakle `git pull` korben na. Bishesh kore `composer.json` ba `app/Providers/AppServiceProvider.php` modified dekhale theme jan ebong changes reconcile korun. `git reset --hard` chalan na.

## Regular code update

### 1. Local PC theke changes push korun

Project root theke:

```bash
git status --short
git add <changed-file-1> <changed-file-2>
git commit -m "Describe the update"
git push origin main
```

Shudhu dorkarer source files stage korun. `.env`, password, database backup, `vendor/`, ba `node_modules/` commit korben na.

### 2. Server-e latest code nin

SSH kore:

```bash
cd ~/applications/we-the-people-challenge
git status --short
git pull --ff-only origin main
```

Local changes-er karone `git pull` fail korle theme jan; `reset --hard` diye changes muchben na.

### 3. Dependencies ebong frontend assets update korun

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
```

### 4. Database migration thakle apply korun

Update-e `database/migrations/` folder-e notun file thakle age database backup nin, tarpor:

```bash
umask 077
mysqldump -u wethepeople_app -p wethepeople > ~/wethepeople-$(date +%F-%H%M%S).sql
php artisan migrate --force
```

Backup command password chaibe; command-er moddhe password likhben na. Shudhu code/assets update hole migration ebong backup step skip korte paren.

### 5. Laravel cache refresh ebong PHP-FPM reload korun

```bash
php artisan optimize:clear
php artisan config:cache
sudo systemctl reload php8.3-fpm
```

Prottek deployment-e `php artisan key:generate` chalan na. Ete encryption key change hoye existing sessions/cookies invalid hote pare.

### 6. Website health check

```bash
sudo systemctl status nginx php8.3-fpm mysql --no-pager
curl -sS -o /dev/null -w 'HTTP %{http_code}\n' https://wethepeoplechallenge.com
```

HTTP `200` ba `302` shadharonoto request successful howar lokkhon. Error hole:

```bash
sudo tail -n 50 /var/log/nginx/error.log
tail -n 50 storage/logs/laravel.log
```

Log share korar age secret, session cookie, ba personal data remove korun.

## Important

- Laravel website Nginx ebong PHP-FPM diye chole; page serve korar jonno `pm2` ba `php artisan serve` chalu rakhte hoy na.
- Background queue job use korle alada Supervisor/systemd worker configure korte hobe.
- `composer.json`-e `shankar/laravel-basic-setting` package auto-discovery bondho rakhar setting ache. Eta remove korle public activation middleware ebong destructive reset route abar register hote pare.
- Production-e HTTPS URL use korun; temporary port `8000` public deployment-er jonno noy.
