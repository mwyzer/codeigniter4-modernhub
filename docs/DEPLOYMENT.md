# ModernHub — Deployment Guide

## Prerequisites

- **Docker** 20.10+ and **Docker Compose** 2.0+
- (Alternative) PHP 8.2+, Composer 2, MySQL 8.0

---

## Docker Deployment (Recommended)

### 1. Clone & Configure

```bash
git clone <your-repo-url> modernhub
cd modernhub
cp .env.example .env
```

Edit `.env`:
```ini
CI_ENVIRONMENT = production
app.baseURL = https://your-domain.com/

DB_HOST = db
DB_USERNAME = modernhub
DB_PASSWORD = your-secure-password
DB_NAME = modernhub
DB_PORT = 3306
```

### 2. Start Containers

```bash
docker compose up -d --build
```

This starts two containers:
- **`modernhub-app`** — PHP 8.2 + Apache on port `8080:80`
- **`modernhub-db`** — MySQL 8.0 on port `3307:3306`

### 3. Run Migrations & Seed

```bash
docker exec modernhub-app php spark migrate
docker exec modernhub-app php spark db:seed DatabaseSeeder
```

### 4. Access

Open `http://localhost:8080` and log in:
- Admin: `admin@modernhub.dev` / `admin123`

### Docker Compose Configuration

```yaml
services:
  app:
    build: .
    container_name: modernhub-app
    ports:
      - "8080:80"
    environment:
      - CI_ENVIRONMENT=development
      - DB_HOST=db
      - DB_USERNAME=modernhub
      - DB_PASSWORD=modernhub_secret
      - DB_NAME=modernhub
      - DB_PORT=3306
    depends_on:
      db:
        condition: service_healthy
    volumes:
      - ./writable:/var/www/html/writable

  db:
    image: mysql:8.0
    container_name: modernhub-db
    ports:
      - "3307:3306"
    environment:
      - MYSQL_ROOT_PASSWORD=root_secret
      - MYSQL_DATABASE=modernhub
      - MYSQL_USER=modernhub
      - MYSQL_PASSWORD=modernhub_secret
    volumes:
      - db_data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 10s
      timeout: 5s
      retries: 5

volumes:
  db_data:
```

---

## Manual Deployment (Without Docker)

### 1. Server Requirements

- PHP 8.2+ with extensions: `mysqli`, `pdo`, `pdo_mysql`, `mbstring`, `intl`, `xml`, `curl`, `bcmath`, `zip`
- Apache 2.4 with `mod_rewrite` enabled
- MySQL 8.0 or MariaDB 10.5+

### 2. Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Configure Apache

Set `DocumentRoot` to the `public/` directory. Example virtual host:

```apache
<VirtualHost *:80>
    ServerName modernhub.local
    DocumentRoot /var/www/modernhub/public

    <Directory /var/www/modernhub/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/modernhub_error.log
    CustomLog ${APACHE_LOG_DIR}/modernhub_access.log combined
</VirtualHost>
```

### 4. Set Permissions

```bash
chown -R www-data:www-data writable/
chmod -R 755 writable/
```

### 5. Configure Environment

Copy `.env.example` to `.env` and set:

```ini
CI_ENVIRONMENT = production
app.baseURL = https://your-domain.com/
DB_HOST = localhost
DB_USERNAME = your_db_user
DB_PASSWORD = your_db_password
DB_NAME = modernhub
```

### 6. Database Setup

```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

---

## Production Checklist

- [ ] Set `CI_ENVIRONMENT = production` in `.env`
- [ ] Change `app.baseURL` to your domain
- [ ] Use strong database passwords
- [ ] Replace Tailwind CDN with a production build (`npx tailwindcss -o public/assets/css/app.css`)
- [ ] Enable HTTPS (Let's Encrypt or similar)
- [ ] Set session cookie to `Secure: true` and `SameSite: Strict`
- [ ] Disable `DebugToolbar` by removing the filter alias
- [ ] Set proper file permissions on `writable/`
- [ ] Configure backups for MySQL data volume
- [ ] Set up monitoring and error alerting

---

## Common Commands

```bash
# Rebuild after code changes
docker compose up --build -d

# View logs
docker compose logs -f app

# Enter container shell
docker exec -it modernhub-app bash

# Run a spark command
docker exec modernhub-app php spark <command>

# MySQL shell
docker exec -it modernhub-db mysql -u modernhub -p

# Stop everything
docker compose down

# Stop and wipe database volume
docker compose down -v
```
