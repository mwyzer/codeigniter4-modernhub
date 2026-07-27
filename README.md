# ModernHub 🚀

> Project & Task Management Dashboard — CodeIgniter 4, Tailwind CSS, MySQL, Docker

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=flat-square&logo=codeigniter)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwindcss)
![Docker](https://img.shields.io/badge/Docker-✔-2496ED?style=flat-square&logo=docker)
![Tests](https://img.shields.io/badge/Tests-45%20passing-brightgreen?style=flat-square)

---

## 📋 Overview

ModernHub is a web-based project & task management dashboard for teams. It features role-based access (admin, manager, member), full CRUD for projects/tasks/users, activity logging, a REST API, and a modern Tailwind CSS UI.

### Key Features

| Feature | Description |
|---|---|
| 🔐 **Auth** | Login/register with bcrypt password hashing, session-based |
| 👥 **Roles** | Admin, Manager, Member — cascading permissions |
| 📁 **Projects** | CRUD with status (`planning→active→on_hold→completed→cancelled`) |
| ✅ **Tasks** | Workflow: `todo→in_progress→review→done`, due dates, assignments |
| 💬 **Comments** | Per-task discussion threads |
| 📊 **Dashboard** | Role-aware stats (projects, tasks, users, upcoming deadlines) |
| 📜 **Activity Logs** | Full audit trail with JSON metadata, IP/user-agent capture |
| 🔌 **REST API** | JSON endpoints under `/api/*` with cookie-based auth |
| 🗑️ **Soft Deletes** | Users, projects, tasks — recoverable |
| 🐳 **Docker** | Two containers (PHP 8.2 Apache + MySQL 8.0), Compose orchestrated |
| 🧪 **Tests** | PHPUnit 10.5 — 45 tests across entities, models, libraries |

---

## 📸 Screenshots

### 🔐 Authentication

| Login | Register |
|---|---|
| ![Login](screenshots/01-login.png) | ![Register](screenshots/02-register.png) |

### 📊 Dashboards

| Admin | Manager | Member |
|---|---|---|
| ![Admin Dashboard](screenshots/03-dashboard-admin.png) | ![Manager Dashboard](screenshots/17-dashboard-manager.png) | ![Member Dashboard](screenshots/18-dashboard-member.png) |

### 📁 Projects

| List | Create | Detail |
|---|---|---|
| ![Projects List](screenshots/04-projects-list.png) | ![Project Create](screenshots/05-project-create.png) | ![Project Detail](screenshots/06-project-detail.png) |

| Edit | Members | Tasks |
|---|---|---|
| ![Project Edit](screenshots/07-project-edit.png) | ![Project Members](screenshots/08-project-members.png) | ![Project Tasks](screenshots/09-project-tasks.png) |

### ✅ Tasks

| Create | Detail | Edit |
|---|---|---|
| ![Task Create](screenshots/10-task-create.png) | ![Task Detail](screenshots/11-task-detail.png) | ![Task Edit](screenshots/12-task-edit.png) |

### 👥 Users

| List | Create | Edit |
|---|---|---|
| ![Users List](screenshots/13-users-list.png) | ![User Create](screenshots/14-user-create.png) | ![User Edit](screenshots/15-user-edit.png) |

### 📜 Activity Logs

![Activity Logs](screenshots/16-activity-logs.png)

---

## �🏗️ Architecture

**Tech Stack:** PHP 8.2+, CodeIgniter 4.7, MySQL 8.0, Tailwind CSS (CDN), Remix Icons, Docker, Apache 2.4

```
Browser → Apache (.htaccess) → public/index.php → CI4 Boot → Filters → Router → Controller
                                                                                    ↓
Browser ← HTML ← View ← Controller ← Entity/Model ← Database
```

- **MVC** with Entities (business logic), Models (DB access), Views (PHP templates)
- **Filters**: `AuthFilter` blocks unauthenticated routes; `RoleFilter` available but not wired
- **Soft Deletes**: `deleted_at` on `users`, `projects`, `tasks`
- **Activity Logging**: Every mutation (create/update/delete) is logged to `activity_logs`

> 📖 Full architecture → [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md)

---

## 🗄️ Database Schema

6 tables, 5 foreign-key relationships:

```mermaid
erDiagram
    users ||--o{ projects : created_by
    users ||--o{ project_members : user_id
    users ||--o{ tasks : "assigned_to / created_by"
    projects ||--o{ project_members : project_id
    projects ||--o{ tasks : project_id
    tasks ||--o{ task_comments : task_id
    users ||--o{ activity_logs : user_id
```

| # | Table | Soft Delete | Purpose |
|---|---|---|---|
| 1 | `users` | ✅ | Accounts, roles (`admin`/`manager`/`member`) |
| 2 | `projects` | ✅ | Projects with status & priority enums |
| 3 | `project_members` | ❌ | Many-to-many user↔project (unique constraint) |
| 4 | `tasks` | ✅ | Tasks with Kanban workflow, due dates |
| 5 | `task_comments` | ❌ | Per-task comments |
| 6 | `activity_logs` | ❌ | Audit trail (action, description, metadata JSON) |

**Foreign Key Behavior:**
- `projects.created_by` → CASCADE on delete
- `tasks.project_id` → CASCADE on delete (tasks removed with project)
- `tasks.assigned_to` → SET NULL on delete (task unassigned if user deleted)
- `activity_logs.user_id/project_id/task_id` → SET NULL on delete

> 📖 Full schema → [`docs/DATABASE.md`](docs/DATABASE.md)

---

## 🔐 Roles & Permissions

| Role | Projects | Tasks | Users | Activity Logs |
|---|---|---|---|---|
| **Admin** | All | All | CRUD + role changes | View all |
| **Manager** | Create, own + member projects | Full control in owned projects | — | — |
| **Member** | View assigned | Update status, comment | — | — |

---

## ⚙️ Quick Start

### Docker (Recommended)

```bash
# Clone & start
git clone <repo-url> && cd modernhub
docker compose up -d --build

# Database setup
docker exec modernhub-app php spark migrate
docker exec modernhub-app php spark db:seed DatabaseSeeder

# Open http://localhost:8080
```

### Manual (PHP + MySQL)

```bash
composer install
cp .env.example .env   # Edit DB credentials
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve         # http://localhost:8080
```

### Default Credentials

| Role | Email | Password |
|---|---|---|
| Admin | `admin@modernhub.dev` | `admin123` |
| Manager | `manager@modernhub.dev` | `manager123` |
| Member | `member@modernhub.dev` | `member123` |

> ⚠️ Change these immediately in production!

---

## 📡 API Reference

**Base URL:** `http://localhost:8080/api` | **Auth:** Session cookie (login via `POST /login` first)

### Response Format

```json
{ "status": "success", "data": { ... } }
{ "status": "error",   "message": "..." }
```

### Endpoints

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| `GET` | `/api/projects` | ✅ | List projects (role-filtered) |
| `GET` | `/api/projects/{id}` | ✅ | Project + member count |
| `POST` | `/api/projects` | ✅ | Create project |
| `PUT` | `/api/projects/{id}` | ✅ | Update project |
| `DELETE` | `/api/projects/{id}` | ✅ | Soft-delete project |
| `GET` | `/api/projects/{id}/tasks` | ✅ | Tasks for a project |
| `GET` | `/api/tasks/{id}` | ✅ | Task with assigned/creator names |
| `POST` | `/api/tasks` | ✅ | Create task |
| `PUT` | `/api/tasks/{id}` | ✅ | Update (done→sets `completed_at`) |
| `DELETE` | `/api/tasks/{id}` | ✅ | Soft-delete task |
| `GET` | `/api/dashboard/stats` | ✅ | Aggregated stats (role-aware) |

> 📖 Full API reference → [`docs/API.md`](docs/API.md)

---

## 🚀 Deployment

### Production Checklist

- [ ] `CI_ENVIRONMENT = production` in `.env`
- [ ] `app.baseURL` set to your domain
- [ ] Strong database passwords
- [ ] Replace Tailwind CDN with built CSS
- [ ] Enable HTTPS (e.g., Let's Encrypt)
- [ ] Session: `Secure: true`, `SameSite: Strict`
- [ ] Disable Debug Toolbar
- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] Database backups configured

### Common Docker Commands

```bash
docker compose up -d --build    # Rebuild & start
docker compose logs -f app      # Tail logs
docker compose down             # Stop containers
docker compose down -v          # Stop + wipe DB volume
docker exec -it modernhub-app bash  # Shell into app
```

> 📖 Full deployment guide → [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md)

---

## 🧪 Testing

**45 tests, 107 assertions — all passing** with PHPUnit 10.5.

### Test Structure

| Suite | File | Tests | Type |
|---|---|---|---|
| Entity | `UserEntityTest` | 12 | Password, roles, avatar, badges |
| Model | `UserModelTest` | 10 | Find, counts, filters, password hashing |
| Model | `ProjectModelTest` | 5 | Stats, recent, members, user projects |
| Model | `TaskModelTest` | 8 | Stats, filtering, assignments, deadlines |
| Library | `AuthTest` | 10 | Login, logout, session, roles |

### Running Tests

```bash
# All tests
docker exec modernhub-app vendor/bin/phpunit --testdox

# Single test class
docker exec modernhub-app vendor/bin/phpunit tests/app/Models/UserModelTest.php

# Single test method
docker exec modernhub-app vendor/bin/phpunit --filter testFindByEmail

# Coverage report
docker exec modernhub-app vendor/bin/phpunit --coverage-html build/coverage
```

> 📖 Full testing plan → [`docs/TESTING.md`](docs/TESTING.md)

---

## 📂 Project Structure

```
codeigniter-/
├── app/
│   ├── Config/             # App, Database, Routes, Filters
│   ├── Controllers/        # HTTP handlers
│   │   └── Api/            # REST JSON controllers
│   ├── Database/
│   │   ├── Migrations/     # Schema (6 files)
│   │   └── Seeds/          # UsersSeeder, DatabaseSeeder
│   ├── Entities/           # User, Project, Task
│   ├── Filters/            # AuthFilter, RoleFilter
│   ├── Helpers/            # auth_helper, activity_helper
│   ├── Libraries/          # Auth service
│   ├── Models/             # Database access layer
│   └── Views/              # PHP templates (layouts, pages, components)
├── tests/
│   └── app/
│       ├── Entities/       # User entity tests
│       ├── Libraries/      # Auth library tests
│       └── Models/         # Model tests
├── docs/                   # Documentation files
│   ├── API.md
│   ├── ARCHITECTURE.md
│   ├── DATABASE.md
│   ├── DEPLOYMENT.md
│   ├── FAQ.md
│   └── TESTING.md
├── public/                 # Web root (index.php, assets)
├── writable/               # Cache, logs, sessions, test cache
├── docker-compose.yml      # Multi-container orchestration
├── Dockerfile              # PHP 8.2 Apache image
├── phpunit.xml.dist        # PHPUnit configuration
└── composer.json           # PHP dependencies
```

---

## ❓ FAQ

**Port 8080 already in use?** Change the port in `docker-compose.yml`:
```yaml
ports: ["3000:80"]
```

**DB connection refused?** Ensure `.env` has `DB_HOST=db` (not `localhost`).

**CSRF errors on forms?** Add `<?= csrf_field() ?>` inside your `<form>`.

**White screen / 500 error?** Set `CI_ENVIRONMENT=development`, check `writable/logs/`.

**API returns 403?** Log in first; the API uses cookie-based sessions — no token needed.

**How do I add a new page?** Create a controller → add a route → create a view → add nav link.

> 📖 More FAQs → [`docs/FAQ.md`](docs/FAQ.md)

---

## 📚 Documentation

| Document | Description |
|---|---|
| [`ARCHITECTURE.md`](docs/ARCHITECTURE.md) | System design, MVC flow, design decisions |
| [`DATABASE.md`](docs/DATABASE.md) | Schema ER diagram, table definitions, migrations |
| [`API.md`](docs/API.md) | REST API endpoints, request/response formats |
| [`DEPLOYMENT.md`](docs/DEPLOYMENT.md) | Docker & manual deployment, production checklist |
| [`TESTING.md`](docs/TESTING.md) | Test strategy, test plans, CI/CD pipeline |
| [`FAQ.md`](docs/FAQ.md) | Troubleshooting, how-to guides, performance tips |

---

## 📄 License

MIT — see [LICENSE](LICENSE) file.


## 📄 License

This project is licensed under the MIT License.
