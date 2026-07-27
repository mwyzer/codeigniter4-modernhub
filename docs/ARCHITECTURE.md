# ModernHub — Architecture & System Design

## Overview

ModernHub is a **Project & Task Management Dashboard** built with the **CodeIgniter 4** PHP framework. It follows the **MVC (Model-View-Controller)** pattern with a RESTful API layer, role-based access control, and activity logging.

## Tech Stack

| Layer | Technology |
|---|---|
| **Language** | PHP 8.2+ |
| **Framework** | CodeIgniter 4.7 |
| **Database** | MySQL 8.0 / MariaDB |
| **Frontend CSS** | Tailwind CSS (CDN) |
| **Icons** | Remix Icons |
| **Containerization** | Docker + Docker Compose |
| **Web Server** | Apache 2.4 |

## Directory Structure

```
codeigniter-/
├── app/
│   ├── Config/          # Application configuration (App, Database, Routes, Filters, etc.)
│   │   └── Boot/        # Environment-specific boot configs (development, production, testing)
│   ├── Controllers/     # HTTP request handlers
│   │   └── Api/         # REST API controllers
│   ├── Database/
│   │   ├── Migrations/  # Database schema migrations
│   │   └── Seeds/       # Initial data seeders
│   ├── Entities/        # Data entities with business logic (User, Project, Task)
│   ├── Filters/         # HTTP middleware (auth, role)
│   ├── Helpers/         # Utility functions (auth, activity)
│   ├── Language/en/     # Translations (English)
│   ├── Libraries/       # Service classes (Auth)
│   ├── Models/          # Database access layer
│   └── Views/           # HTML templates (PHP-based)
│       ├── auth/        # Login & register pages
│       ├── components/  # Navbar, sidebar fragments
│       ├── dashboard/   # Dashboard view
│       ├── layouts/     # Auth & dashboard layout wrappers
│       ├── members/     # Project member management
│       ├── projects/    # Project CRUD pages
│       ├── tasks/       # Task management pages
│       └── users/       # User management pages
├── public/
│   ├── index.php        # Web entry point (front controller)
│   └── assets/          # Static assets (CSS, JS, images)
├── writable/            # Runtime data (cache, logs, sessions)
├── Dockerfile           # Container image definition
├── docker-compose.yml   # Multi-container orchestration
├── composer.json        # PHP dependencies
└── .env                 # Environment variables
```

## Architecture Patterns

### MVC Request Lifecycle

```mermaid
sequenceDiagram
    Browser->>Apache: HTTP Request
    Apache->>index.php: Rewrite to public/index.php
    index.php->>Boot.php: Boot application (autoloader, constants)
    Boot.php->>CodeIgniter: Initialize framework
    CodeIgniter->>Filters: Run global filters (CSRF, Auth)
    Filters->>Router: Match route
    Router->>Controller: Dispatch to controller method
    Controller->>Model: Query database
    Model->>Database: Execute SQL
    Database-->>Model: Return results
    Model-->>Controller: Return entities/arrays
    Controller->>View: Pass data to template
    View-->>Controller: Rendered HTML
    Controller-->>Browser: HTTP Response
```

### Authentication Flow

1. **`AuthFilter`** runs on all protected routes (those under the `auth` filter group)
2. It checks `session('user_id')` — if missing, redirects to `/login`
3. It loads the user from DB and verifies `is_active = true`
4. If deactivated, session is destroyed and user is redirected

### Role-Based Access Control (RBAC)

Three built-in roles with cascading privileges:

| Role | Permissions |
|---|---|
| **Admin** | Full access: all projects, users, activity logs |
| **Manager** | Own projects, tasks within those projects |
| **Member** | Assigned tasks only |

Role checks are performed **inline in controllers** using `$this->isAdmin()`, `$this->isManager()`, `$this->isMember()` methods from `BaseController`. The `role` filter alias is registered but not applied in routing — all gating is explicit in controller code.

### Soft Deletes

Applied to three core tables: `users`, `projects`, and `tasks`. When a record is "deleted", the `deleted_at` timestamp is set and the record is excluded from normal queries. `project_members`, `task_comments`, and `activity_logs` are truly hard-deleted.

## Key Design Decisions

| Decision | Rationale |
|---|---|
| `BaseController` as abstract parent | Shared helpers, auth methods, JSON responses, activity logging |
| Entity pattern with accessors | Encapsulates status badges, progress computation, role checks |
| `Auth` library separate from controller | Reusable authentication service |
| Activity logging on every action | Full audit trail for compliance/debugging |
| API controllers under `/api/*` | Clean separation of web views and API responses |
| Tailwind CDN in development | Fast iteration; switch to build tool for production |
| PSR-4 autoloading via Composer | Standard PHP autoloading for `App\` namespace |

## Data Flow — Project Creation Example

```mermaid
flowchart TD
    A[User submits form] --> B{CSRF valid?}
    B -->|No| C[403 Forbidden]
    B -->|Yes| D{AuthFilter: logged in?}
    D -->|No| E[Redirect /login]
    D -->|Yes| F[Projects::store]
    F --> G[Validate input]
    G --> H[Insert into projects table]
    H --> I[Auto-add creator as project_member with role=manager]
    I --> J[Log activity: 'created_project']
    J --> K[Redirect with success message]
```

## Environment Configuration

The `.env` file controls:
- `CI_ENVIRONMENT` → `development` / `production` / `testing`
- `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`, `DB_PORT`
- `app.baseURL` → `http://localhost:8080/`
