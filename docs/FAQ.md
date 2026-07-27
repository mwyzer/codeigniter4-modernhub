# ModernHub — Frequently Asked Questions

## General

### What is ModernHub?

ModernHub is a web-based **Project & Task Management Dashboard** built with CodeIgniter 4. It supports multiple user roles (admin, manager, member), project CRUD, task management with status workflows, activity logging, and a REST API.

### What are the default credentials?

| Role | Email | Password |
|---|---|---|
| Admin | `admin@modernhub.dev` | `admin123` |
| Manager | `manager@modernhub.dev` | `manager123` |
| Member | `member@modernhub.dev` | `member123` |

> **Change these immediately in production!**

---

## Setup & Configuration

### Docker: Port 8080 is already in use

Change the port mapping in `docker-compose.yml`:
```yaml
ports:
  - "3000:80"    # Map to port 3000 instead
```

### Database connection refused

1. Ensure the `db` container is healthy: `docker compose ps`
2. Check `.env` has `DB_HOST=db` (not `localhost`)
3. Wait for healthcheck: the `app` container waits for `db` to be healthy

### CSRF errors on forms

All POST forms must include:
```php
<?= csrf_field() ?>
```
Or in plain HTML:
```html
<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
```

### "Undefined constant CI_ENVIRONMENT" error

This is a known CI4 configuration issue. The constant is `ENVIRONMENT`, not `CI_ENVIRONMENT`. If you encounter this:
- Check `app/Config/Events.php` — use `ENVIRONMENT`, not `CI_ENVIRONMENT`
- Check `app/Config/Boot/*.php` files — they should reference `ENVIRONMENT`

---

## Features

### How do roles work?

| Role | Can do |
|---|---|
| **Admin** | Everything: all projects, all users, activity logs, API |
| **Manager** | Create projects, manage members, manage tasks in their projects |
| **Member** | View assigned tasks, update task status, add comments |

### Can I change a user's role?

Yes. An admin can edit any user at `/users/{id}/edit` and change their role.

### How does soft delete work?

When you "delete" a project, task, or user, the `deleted_at` column is set to the current timestamp. The record remains in the database but is hidden from all queries. This allows recovery if needed.

### How are task statuses managed?

Tasks follow a workflow:
```
todo → in_progress → review → done
```

When a task is moved to `done`, `completed_at` is auto-set. Moving away from `done` clears it.

---

## Troubleshooting

### White screen / 500 error

1. Set `CI_ENVIRONMENT = development` in `.env`
2. Check the CI4 error logs: `writable/logs/`
3. Run `docker compose logs app` for Apache errors
4. Verify `writable/` is writable by the web server

### Migration fails

```bash
# Reset everything
docker exec modernhub-app php spark migrate:refresh

# Check migration status
docker exec modernhub-app php spark migrate:status
```

### Sessions not persisting

- Ensure `writable/session/` is writable
- Check `$sessionSavePath` in `app/Config/App.php`
- In Docker: the `writable/` folder is mounted as a volume

### API returns 403

API endpoints require authentication. You must:
1. Log in via `POST /login`
2. Send the session cookie with API requests
3. API endpoints do **not** require CSRF tokens

---

## Development

### How do I add a new page?

1. Create a controller in `app/Controllers/`
2. Add a route in `app/Config/Routes.php`
3. Create a view in `app/Views/`
4. Add navigation link in `app/Views/components/sidebar.php`

### How do I create a migration?

```bash
php spark make:migration CreateNewTable
```

Edit the generated file in `app/Database/Migrations/`, then:
```bash
php spark migrate
```

### Tailwind classes not updating?

The project uses Tailwind CDN in development. For production, build Tailwind locally:

```bash
npx tailwindcss -i ./src/input.css -o ./public/assets/css/app.css --watch
```

Then replace the CDN `<script>` tag with a `<link>` to the built CSS.

---

## Performance

### Optimizing for production

1. Run `composer install --no-dev --optimize-autoloader`
2. Replace Tailwind CDN with built CSS
3. Set `CI_ENVIRONMENT = production`
4. Enable OPcache in `php.ini`
5. Use a MySQL connection pool (e.g., ProxySQL)

### Reducing Docker image size

The current Dockerfile includes dev dependencies. For production, use a multi-stage build that:
1. Copies only runtime files
2. Runs `composer install --no-dev`
3. Uses `php:8.2-apache` as the final stage
