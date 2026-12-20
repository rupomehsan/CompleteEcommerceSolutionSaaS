# SaaS সার্ভার সেটআপ (VPS)

এই ফোল্ডারের ফাইলগুলো দিয়ে একটি নতুন VPS-এ পুরো প্ল্যাটফর্ম চালু করা যায়।
উদাহরণে মূল ডোমেইন `yourapp.com`, সার্ভার IP `203.0.113.10`, আর কোড রাখা হবে `/var/www/saas`-এ।
নিজের মান দিয়ে বদলে নিন।

| ফাইল | কাজ |
|---|---|
| `nginx-saas.conf` | প্ল্যাটফর্ম ও সব শপের সাবডোমেইন (`*.yourapp.com`), wildcard SSL |
| `Caddyfile` | Nginx-এর বিকল্প। কাস্টম ডোমেইনের SSL নিজে থেকে তৈরি করে (on-demand TLS) |
| `supervisor-saas-worker.conf` | queue worker (প্রভিশনিং, ইমেইল, নোটিফিকেশন) |
| `crontab.txt` | scheduler (বিলিং, ডোমেইন যাচাই) + রাতের ব্যাকআপ |
| `backup.sh` | DB dump + uploads, ১৪ দিন রাখা হয়, চাইলে rclone দিয়ে অফসাইটে কপি |
| `env.production.example` | প্রোডাকশনের `.env`-এ যা যোগ করতে হবে |

> **cPanel বা shared hosting-এ এটা চলবে না।** wildcard সাবডোমেইন, প্রতিটি কাস্টম ডোমেইনের SSL, queue worker আর cron লাগবে।

---

## ১. সার্ভার প্রস্তুত (Ubuntu 22.04/24.04)

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server redis-server supervisor unzip git \
  php8.2-fpm php8.2-cli php8.2-mysql php8.2-redis php8.2-mbstring php8.2-xml \
  php8.2-curl php8.2-zip php8.2-gd php8.2-bcmath php8.2-intl
# Composer + Node 20
curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash - && sudo apt install -y nodejs
```

MySQL-এ একটি ডাটাবেস ও ইউজার তৈরি করুন (`CREATE DATABASE saas; CREATE USER …; GRANT ALL ON saas.* …`)।

## ২. DNS (ডোমেইন প্রোভাইডার বা Cloudflare)

| Type | Name | Value |
|---|---|---|
| A | `yourapp.com` | `203.0.113.10` |
| A | `*.yourapp.com` | `203.0.113.10` |
| A | `shops.yourapp.com` | `203.0.113.10` (মার্চেন্টদের CNAME এখানে আসবে) |

Cloudflare ব্যবহার করলে wildcard রেকর্ডে প্রক্সি (কমলা মেঘ) চালু রাখতে পারেন। মার্চেন্টের কাস্টম ডোমেইন যাচাই হয় TXT রেকর্ড দিয়ে, তাই প্রক্সি তাতে সমস্যা করে না।

## ৩. কোড ও `.env`

```bash
sudo mkdir -p /var/www/saas && sudo chown $USER:www-data /var/www/saas
git clone <repo> /var/www/saas && cd /var/www/saas
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env && php artisan key:generate
# env.production.example-এর লাইনগুলো .env-এ বসান, DB তথ্য দিন
php artisan passport:keys
sudo chown -R www-data:www-data storage bootstrap/cache public/uploads
```

**নতুন (খালি) সার্ভার:** নিচের migrate কমান্ডগুলো চালান, তারপর `php artisan db:seed --class="Modules\Management\UserManagement\Role\Database\Seeders\PermissionSeeder"`, প্ল্যান আর প্ল্যাটফর্ম অ্যাডমিনের seeder (`config/tenancy.php` → `global_seeders`), শেষে `php artisan passport:install`।
**বর্তমান লাইভ শপ থেকে আসছেন:** ধাপ ৮ দেখুন।

```bash
php artisan migrate --force
php artisan migrate --force --path="Modules/Management/*/Migrations"
php artisan migrate --force --path="Modules/Management/*/*/Migrations"
php artisan migrate --force --path="Modules/Management/*/*/*/Migrations"
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## ৪. Wildcard SSL (Nginx ব্যবহার করলে)

wildcard সার্টিফিকেটের জন্য HTTP চ্যালেঞ্জ কাজ করে না, DNS-01 লাগে। Cloudflare DNS-এর উদাহরণ:

```bash
sudo apt install -y certbot python3-certbot-dns-cloudflare
# ~/.secrets/cloudflare.ini:  dns_cloudflare_api_token = <Zone.DNS edit token>
chmod 600 ~/.secrets/cloudflare.ini
sudo certbot certonly --dns-cloudflare --dns-cloudflare-credentials ~/.secrets/cloudflare.ini \
  -d yourapp.com -d '*.yourapp.com'
sudo certbot renew --dry-run      # নিজে থেকে রিনিউ হচ্ছে কি না যাচাই
```

তারপর:

```bash
sudo cp deploy/saas/nginx-saas.conf /etc/nginx/sites-available/saas.conf   # yourapp.com বদলে নিন
sudo ln -s /etc/nginx/sites-available/saas.conf /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

**কাস্টম ডোমেইন (Pro/Growth প্ল্যান):** এর জন্য দুটি উপায়।
- **Caddy:** `Caddyfile` দিয়ে Nginx-এর বদলে Caddy চালান। Caddy শুধু যাচাই হওয়া ডোমেইনের জন্য সার্টিফিকেট নেয় (`/internal/tls-check`)।
- **Cloudflare for SaaS (Custom Hostnames):** Nginx থাকবে, SSL দেবে Cloudflare।

## ৫. Queue worker ও scheduler

```bash
sudo cp deploy/saas/supervisor-saas-worker.conf /etc/supervisor/conf.d/
sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl status
sudo crontab -u www-data -e        # crontab.txt-এর দুটি লাইন বসান
php artisan schedule:list          # saas:* কমান্ডগুলো দেখা যাবে
```

প্রতিবার deploy-এর পর `php artisan queue:restart` চালান।

## ৬. ব্যাকআপ

```bash
chmod +x deploy/saas/backup.sh
sudo -u www-data APP_DIR=/var/www/saas deploy/saas/backup.sh     # একবার হাতে চালিয়ে দেখুন
```

মাসে অন্তত একবার ব্যাকআপ থেকে আলাদা DB-তে restore করে দেখুন যে ব্যাকআপ আসলেই কাজ করে। কোনো শপের আলাদা কপি লাগলে: `php artisan saas:export-tenant <slug>`।

## ৭. মনিটরিং

- Uptime monitor (UptimeRobot, BetterStack…) দিয়ে `https://yourapp.com/health` দেখুন। ঠিক থাকলে 200 আসে, DB বা cache বন্ধ থাকলে 503।
- `.env`-এ `SAAS_ALERT_EMAIL` দিলে কোনো queued job ফেল করলে ইমেইল আসবে। লগে `tenant_id` থাকে।

## ৮. বর্তমান লাইভ শপকে SaaS-এ আনা (tenant #1)

**আগে স্টেজিং সার্ভারে প্রোডাকশন ডাটার কপি দিয়ে পুরোটা চালিয়ে দেখুন।**

```bash
php artisan down                                   # মেইনটেন্যান্স মোড
deploy/saas/backup.sh                              # ব্যাকআপ
git pull && composer install --no-dev && npm ci && npm run build
php artisan migrate --force --path="Modules/Management/*/*/*/Migrations"   # নতুন টেবিল + tenant_id
php artisan saas:adopt-existing-shop --slug=myshop --name="My Shop" --domain=myshop.com
php artisan up
```

`saas:adopt-existing-shop` বর্তমান সব ডাটা একটি শপে (tenant) বসিয়ে দেয়। পুরনো ডোমেইন সেই শপের যাচাই করা ডোমেইন হয়ে যায়, তাই ক্রেতারা কোনো পরিবর্তন টের পাবেন না। কমান্ডটি আবার চালালেও কোনো সমস্যা হয় না (idempotent)। বিস্তারিত দেখতে চালান `php artisan saas:adopt-existing-shop --help`।

## ৯. লঞ্চের পর যাচাই (smoke test)

- [ ] `https://yourapp.com` → ল্যান্ডিং পেজ, `https://yourapp.com/signup` → সাইনআপ
- [ ] একটি টেস্ট শপ সাইনআপ → ইমেইলে OTP → অটো-লগইন → সেটআপ উইজার্ড
- [ ] `https://<slug>.yourapp.com` সবুজ তালা (SSL) সহ খোলে
- [ ] একটি টেস্ট অর্ডার → অ্যাডমিনে দেখা যায়
- [ ] `https://platform.yourapp.com` → লগইন → শপ লিস্টে নতুন শপ আছে
- [ ] `/health` → 200, `supervisorctl status` → RUNNING
- [ ] প্ল্যাটফর্ম অ্যাডমিনের ডিফল্ট পাসওয়ার্ড (`platform@admin.com` / `@12345678`) বদলানো হয়েছে
