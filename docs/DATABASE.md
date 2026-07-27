# ModernHub — Database Schema

## Overview

ModernHub uses **MySQL 8.0** with **6 tables**, 5 foreign-key relationships, and 3 soft-delete columns. The `users`, `projects`, and `tasks` tables use soft deletion (`deleted_at` timestamp). All timestamps are `DATETIME` with `NULL` defaults.

## ER Diagram

```mermaid
erDiagram
    users ||--o{ projects : "created_by"
    users ||--o{ project_members : "user_id"
    users ||--o{ tasks : "assigned_to"
    users ||--o{ tasks : "created_by"
    users ||--o{ task_comments : "user_id"
    users ||--o{ activity_logs : "user_id"
    projects ||--o{ project_members : "project_id"
    projects ||--o{ tasks : "project_id"
    projects ||--o{ activity_logs : "project_id"
    tasks ||--o{ task_comments : "task_id"
    tasks ||--o{ activity_logs : "task_id"

    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password
        varchar full_name
        varchar avatar
        enum role
        tinyint is_active
        datetime last_login
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    projects {
        int id PK
        varchar name
        text description
        enum status
        enum priority
        date start_date
        date end_date
        int created_by FK
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    project_members {
        int id PK
        int project_id FK
        int user_id FK
        enum role
        datetime created_at
    }

    tasks {
        int id PK
        int project_id FK
        varchar title
        text description
        enum status
        enum priority
        int assigned_to FK
        int created_by FK
        date due_date
        datetime completed_at
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    task_comments {
        int id PK
        int task_id FK
        int user_id FK
        text content
        datetime created_at
        datetime updated_at
    }

    activity_logs {
        int id PK
        int user_id FK
        int project_id FK
        int task_id FK
        varchar action
        text description
        json metadata
        varchar ip_address
        varchar user_agent
        datetime created_at
    }
```

---

## Tables

### `users`

Stores all user accounts with role-based access.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | Primary key |
| `username` | `VARCHAR(100)` | `UNIQUE` | Login username |
| `email` | `VARCHAR(255)` | `UNIQUE` | Login email |
| `password` | `VARCHAR(255)` | | Bcrypt-hashed password |
| `full_name` | `VARCHAR(255)` | | Display name |
| `avatar` | `VARCHAR(255)` | `NULL` | Avatar URL (uses ui-avatars.com fallback) |
| `role` | `ENUM('admin','manager','member')` | `DEFAULT 'member'` | Access control role |
| `is_active` | `TINYINT(1)` | `DEFAULT 1` | Whether account is enabled |
| `last_login` | `DATETIME` | `NULL` | Timestamp of last login |
| `created_at` | `DATETIME` | `NULL` | Record creation |
| `updated_at` | `DATETIME` | `NULL` | Last update |
| `deleted_at` | `DATETIME` | `NULL` | Soft delete marker |

**Seed data:**
| Username | Email | Role | Full Name |
|---|---|---|---|
| `admin` | `admin@modernhub.dev` | admin | System Administrator |
| `manager` | `manager@modernhub.dev` | manager | Project Manager |
| `member` | `member@modernhub.dev` | member | Team Member |

---

### `projects`

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | Primary key |
| `name` | `VARCHAR(255)` | `NOT NULL` | Project name |
| `description` | `TEXT` | `NULL` | Project details |
| `status` | `ENUM('planning','active','on_hold','completed','cancelled')` | `DEFAULT 'planning'` | Current phase |
| `priority` | `ENUM('low','medium','high','urgent')` | `DEFAULT 'medium'` | Importance level |
| `start_date` | `DATE` | `NULL` | Project start |
| `end_date` | `DATE` | `NULL` | Project deadline |
| `created_by` | `INT(11) UNSIGNED` | `FK → users.id CASCADE` | Creator of the project |
| `created_at` | `DATETIME` | `NULL` | |
| `updated_at` | `DATETIME` | `NULL` | |
| `deleted_at` | `DATETIME` | `NULL` | Soft delete |

---

### `project_members`

Junction table linking users to projects with a project-level role.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | |
| `project_id` | `INT(11) UNSIGNED` | `FK → projects.id CASCADE` | |
| `user_id` | `INT(11) UNSIGNED` | `FK → users.id CASCADE` | |
| `role` | `ENUM('manager','member')` | `DEFAULT 'member'` | Role **within** the project |
| `created_at` | `DATETIME` | `NULL` | |

> **Unique constraint** on `(project_id, user_id)` prevents duplicate memberships.

---

### `tasks`

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | |
| `project_id` | `INT(11) UNSIGNED` | `FK → projects.id CASCADE` | Parent project |
| `title` | `VARCHAR(255)` | `NOT NULL` | Task title |
| `description` | `TEXT` | `NULL` | Task details |
| `status` | `ENUM('todo','in_progress','review','done')` | `DEFAULT 'todo'` | Workflow stage |
| `priority` | `ENUM('low','medium','high','urgent')` | `DEFAULT 'medium'` | Importance |
| `assigned_to` | `INT(11) UNSIGNED` | `NULL, FK → users.id SET NULL` | Who's working on it |
| `created_by` | `INT(11) UNSIGNED` | `FK → users.id CASCADE` | Who created the task |
| `due_date` | `DATE` | `NULL` | Deadline |
| `completed_at` | `DATETIME` | `NULL` | Auto-set when status → `done` |
| `created_at` | `DATETIME` | `NULL` | |
| `updated_at` | `DATETIME` | `NULL` | |
| `deleted_at` | `DATETIME` | `NULL` | Soft delete |

---

### `task_comments`

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | |
| `task_id` | `INT(11) UNSIGNED` | `FK → tasks.id CASCADE` | Parent task |
| `user_id` | `INT(11) UNSIGNED` | `FK → users.id CASCADE` | Comment author |
| `content` | `TEXT` | `NOT NULL` | Comment text |
| `created_at` | `DATETIME` | `NULL` | |
| `updated_at` | `DATETIME` | `NULL` | |

---

### `activity_logs`

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `INT(11) UNSIGNED` | `PK, AUTO_INCREMENT` | |
| `user_id` | `INT(11) UNSIGNED` | `NULL, FK → users.id SET NULL` | Who performed the action |
| `project_id` | `INT(11) UNSIGNED` | `NULL, FK → projects.id SET NULL` | Related project |
| `task_id` | `INT(11) UNSIGNED` | `NULL, FK → tasks.id SET NULL` | Related task |
| `action` | `VARCHAR(100)` | `NOT NULL` | Action type (e.g., `created_project`, `logged_in`) |
| `description` | `TEXT` | `NULL` | Human-readable description |
| `metadata` | `JSON` | `NULL` | Extended data (flexible) |
| `ip_address` | `VARCHAR(45)` | `NULL` | Client IP (auto-captured) |
| `user_agent` | `VARCHAR(255)` | `NULL` | Browser user agent (auto-captured) |
| `created_at` | `DATETIME` | `NULL` | When the action happened |

> Indexed on `created_at` for fast chronological queries.

---

## Migration Order

| # | Migration File | Table |
|---|---|---|
| 1 | `2025-01-01-000001_CreateUsersTable.php` | `users` |
| 2 | `2025-01-01-000002_CreateProjectsTable.php` | `projects` |
| 3 | `2025-01-01-000003_CreateProjectMembersTable.php` | `project_members` |
| 4 | `2025-01-01-000004_CreateTasksTable.php` | `tasks` |
| 5 | `2025-01-01-000005_CreateTaskCommentsTable.php` | `task_comments` |
| 6 | `2025-01-01-000006_CreateActivityLogsTable.php` | `activity_logs` |

## Running Migrations

```bash
# Fresh migration
php spark migrate

# Rollback last batch
php spark migrate:rollback

# Refresh all (rollback + migrate)
php spark migrate:refresh

# Seed with default data
php spark db:seed DatabaseSeeder
```
