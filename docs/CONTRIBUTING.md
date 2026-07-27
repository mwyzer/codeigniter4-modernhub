# ModernHub — Contributing Guide

## Getting Started

### 1. Fork & Clone

```bash
git clone <your-fork-url> modernhub
cd modernhub
```

### 2. Set Up Dev Environment

```bash
# Copy environment file
cp .env.example .env

# Start Docker
docker compose up --build -d

# Run migrations and seed
docker exec modernhub-app php spark migrate
docker exec modernhub-app php spark db:seed DatabaseSeeder
```

App is now running at `http://localhost:8080`.

### 3. Enable Debug Mode

Set in `.env`:
```ini
CI_ENVIRONMENT = development
```

The debug toolbar and detailed error pages will be active.

---

## Project Conventions

### Code Style

- **PHP**: PSR-12 coding standard
- **Indentation**: 4 spaces (PHP)
- **Line length**: 120 characters preferred
- **Naming**: `camelCase` for methods, `PascalCase` for classes, `snake_case` for table columns

### File Organization

| What | Where |
|---|---|
| New controllers | `app/Controllers/` (or `app/Controllers/Api/` for API) |
| New models | `app/Models/` |
| New entities | `app/Entities/` |
| New views | `app/Views/<feature>/` |
| New migrations | `app/Database/Migrations/` (timestamped filename) |
| New helpers | `app/Helpers/` |
| New filters | `app/Filters/` |
| Configuration | `app/Config/` |

### Migrations

- Filename: `YYYY-MM-DD-HHMMSS_DescriptionOfChange.php`
- Always use `UP` and `DOWN` methods for reversibility
- Add foreign keys where appropriate
- Test both `migrate` and `rollback`

### Models

- Extend `CodeIgniter\Model`
- Set `$allowedFields` explicitly — never use empty array
- Use Entities for business logic (status badges, role checks)
- Keep query building in the model, not in controllers

### Controllers

- Extend `App\Controllers\BaseController`
- Use `$this->logActivity()` for any data mutation
- Return `$this->jsonResponse()` for API endpoints
- Guard role-sensitive methods with `$this->isAdmin()` etc.

### Views

- Use the layout system: `<?= $this->extend('layouts/dashboard') ?>`
- Use `<?= $this->section('content') ?>` for main content
- Tailwind CSS classes for all styling
- Remix Icons: `<i class="ri-icon-name"></i>`

---

## Adding a New Feature

### Example: Adding a "Labels" system

1. **Migration:**
   ```bash
   php spark make:migration CreateLabelsTable
   ```

2. **Model:** `app/Models/LabelModel.php`
   ```php
   class LabelModel extends Model
   {
       protected $table = 'labels';
       protected $allowedFields = ['name', 'color', 'project_id'];
   }
   ```

3. **Controller:** `app/Controllers/Labels.php`
   ```php
   class Labels extends BaseController
   {
       public function store(int $projectId)
       {
           // Validate, insert, log activity, redirect
       }
   }
   ```

4. **Route:** Add to `app/Config/Routes.php` under the `auth` group
   ```php
   $routes->post('projects/(:num)/labels/store', 'Labels::store/$1');
   ```

5. **Views:** Create `app/Views/labels/` with index, create, edit templates

---

## Testing

### Before Submitting

```bash
# Lint your PHP
docker exec modernhub-app find app -name "*.php" -exec php -l {} \;

# Test all routes manually
# Login → Dashboard → Projects → Tasks → Users → Activity Logs

# Run migrations fresh
docker exec modernhub-app php spark migrate:refresh
docker exec modernhub-app php spark db:seed DatabaseSeeder
```

### Pull Request Checklist

- [ ] I have tested the feature manually
- [ ] Migrations run without errors
- [ ] No hardcoded credentials
- [ ] Activity logging added for data mutations
- [ ] CSRF protection respected (use form helpers or hidden inputs)
- [ ] Role checks added for protected actions
- [ ] No debug code (var_dump, dd, etc.)
- [ ] Existing functionality not broken

---

## Need Help?

- Check the [Architecture](ARCHITECTURE.md) doc for system design
- Check the [API](API.md) doc for endpoint reference
- Check the [Database](DATABASE.md) doc for schema details
- Check the [FAQ](FAQ.md) for common issues
