# ModernHub — Testing Plan

## Overview

This document outlines the testing strategy for ModernHub, covering what to test, how to test it, and the tools/approach for each layer of the application.

---

## Testing Pyramid

```mermaid
graph TD
    E2E["🔴 E2E Tests\n(Playwright / Browser)\nFull user flows"]
    API["🟡 API Tests\n(cURL / Postman / PHPUnit)\nEndpoint contract tests"]
    UNIT["🟢 Unit Tests\n(PHPUnit)\nModels, Entities, Libraries"]

    E2E --- API --- UNIT
```

---

## 1. Unit Tests (`tests/app/`)

**Tool:** PHPUnit (bundled with CodeIgniter 4)

### Models

| Test | What to Verify |
|---|---|
| `UserModelTest` | `findByEmail()` returns null for missing user; `findByEmail()` returns entity for valid email; `getTotalUsers()` returns correct count; `getNewUsersThisMonth()` filters by current month; `beforeInsert` hashes password |
| `ProjectModelTest` | `getProjectStats()` returns `['total','active','completed','on_hold']` keys; `getRecentProjects(3)` returns max 3 records; `getProjectsByUser()` returns only user's projects; `getProjectWithMembers()` includes `member_count`, `task_count` |
| `TaskModelTest` | `getTaskStats()` returns `['total','todo','in_progress','review','done']`; `getTaskStats($projectId)` filters by project; `getUpcomingDeadlines(7)` returns only tasks due within 7 days; `getTasksByUser()` returns only assigned tasks |
| `TaskCommentModelTest` | `getTaskComments()` returns comments joined with user info, ordered by `created_at ASC` |
| `ProjectMemberModelTest` | `isMember()` returns true/false correctly; duplicate insert fails (unique constraint); `getUserProjectIds()` returns correct array |
| `ActivityLogModelTest` | `logActivity()` auto-fills `ip_address` and `user_agent`; `getRecentLogs(10)` returns max 10; `getProjectLogs()` filters by project; `getUserLogs()` filters by user |

### Entities

| Test | What to Verify |
|---|---|
| `UserEntityTest` | `setPassword()` produces bcrypt hash; `verifyPassword()` succeeds with correct password and fails with wrong; `isAdmin()`/`isManager()`/`isMember()` match role; `getAvatarUrl()` returns ui-avatars.com URL with indigo color; `getRoleBadge()` returns correct Tailwind classes per role |
| `ProjectEntityTest` | `getStatusBadge()` returns correct color per status; `getProgress()` computes `completed_tasks / task_count * 100`; `isActive()` / `isCompleted()` work |
| `TaskEntityTest` | `getStatusBadge()` returns correct color per status; `isOverdue()` = true when `due_date < now` and status ≠ done; `isAssignedTo()` matches user ID |

### Libraries

| Test | What to Verify |
|---|---|
| `AuthTest` | `attempt()` succeeds with valid credentials; `attempt()` fails with wrong password; `attempt()` fails for inactive user; `loginById()` sets session correctly; `logout()` destroys session; `hasRole()` and `hasAnyRole()` work |

### Helpers

| Test | What to Verify |
|---|---|
| `AuthHelperTest` | `is_logged_in()` returns true after login; `current_user_id()` returns int; `current_user_role()` returns correct role string; `is_admin()` / `is_manager()` match session role |
| `ActivityHelperTest` | `log_activity()` inserts row into `activity_logs` table |

---

## 2. API Contract Tests (`tests/api/`)

**Tool:** PHPUnit with `HTTP\CURLRequest` or external cURL scripts

### Authentication

| Test | Endpoint | Expected |
|---|---|---|
| Login with valid credentials | `POST /login` (API flow) | 200, session cookie set |
| Login with invalid password | `POST /login` | 200 with error message |
| API without session | `GET /api/projects` | Redirect to `/login` |
| API with valid session | `GET /api/projects` | 200, JSON array |

### Projects API

| Test | Endpoint | Expected |
|---|---|---|
| List projects (admin) | `GET /api/projects` | Returns all projects |
| List projects (member) | `GET /api/projects` | Returns only user's projects |
| Get single project | `GET /api/projects/1` | 200 with `member_count` |
| Get missing project | `GET /api/projects/999` | 404 |
| Create project (valid) | `POST /api/projects` with `{"name":"Test"}` | 201 with `id` |
| Create project (missing name) | `POST /api/projects` with `{}` | 400 |
| Update project | `PUT /api/projects/1` with `{"name":"New"}` | 200 |
| Delete project | `DELETE /api/projects/1` | 200 |
| Delete missing project | `DELETE /api/projects/999` | 404 |

### Tasks API

| Test | Endpoint | Expected |
|---|---|---|
| List tasks for project | `GET /api/projects/1/tasks` | 200, array of tasks |
| Get single task with relations | `GET /api/tasks/1` | 200, includes `assigned_to_name`, `created_by_name` |
| Create task (valid) | `POST /api/tasks` with `{"project_id":1,"title":"Test"}` | 201 |
| Create task (missing project_id) | `POST /api/tasks` with `{"title":"Test"}` | 400 |
| Update task | `PUT /api/tasks/1` | 200 |
| Mark task as done | `PUT /api/tasks/1` with `{"status":"done"}` | 200, `completed_at` auto-set |
| Move task back from done | `PUT /api/tasks/1` with `{"status":"todo"}` | 200, `completed_at` cleared |
| Delete task | `DELETE /api/tasks/1` | 200 |

### Dashboard API

| Test | Endpoint | Expected |
|---|---|---|
| Dashboard stats (admin) | `GET /api/dashboard/stats` | 200, includes `projects`, `tasks`, `users`, `upcoming` |
| Dashboard stats (member) | `GET /api/dashboard/stats` | 200, role-appropriate data |

---

## 3. End-to-End Tests (`tests/e2e/`)

**Tool:** Playwright (Node.js) or Laravel Dusk-style browser tests

### Authentication Flows

| Test | Steps | Expected |
|---|---|---|
| Register new user | Fill `/register` form → Submit → Redirect | User created, redirected to login |
| Login with valid credentials | Fill `/login` → Submit | Redirected to `/dashboard` |
| Login with invalid credentials | Fill `/login` with wrong password | Error message shown, still on `/login` |
| Logout | Click logout from dashboard | Session destroyed, redirected to `/login` |
| Access protected page while logged out | Visit `/dashboard` directly | Redirected to `/login` with message |

### Project Management

| Test | Steps | Expected |
|---|---|---|
| Create project | `/projects/create` → Fill form → Submit | Redirect to `/projects`, project appears in list |
| View project detail | Click project → `/projects/1` | Shows members, tasks, stats |
| Edit project | `/projects/1/edit` → Change name → Submit | Project updated, confirmation message shown |
| Delete project | Click delete → Confirm | Project removed from list |

### Task Management

| Test | Steps | Expected |
|---|---|---|
| Create task in project | Navigate to project → Tasks → Create → Fill form | Task appears in task list |
| Update task status (AJAX) | Click status dropdown → Select "In Progress" | Status changes, no page reload |
| Add comment to task | Navigate to task → Type comment → Submit | Comment appears in list |
| Task completed_at auto-set | Change status to "Done" | `completed_at` timestamp visible |

### User Management (Admin)

| Test | Steps | Expected |
|---|---|---|
| List users | Visit `/users` | All users shown in table |
| Create user | `/users/create` → Fill form → Submit | New user appears in list |
| Edit user | Edit a user → Change role → Submit | Role updated |
| Delete user | Click delete → Confirm | User removed from list |

### Member Management

| Test | Steps | Expected |
|---|---|---|
| Add member to project | `/projects/1/members` → Select user → Add | Member appears in list |
| Remove member | Click remove → Confirm | Member removed from project |
| Prevent duplicate member | Try adding same user twice | Error message shown |

### Role Enforcement

| Test | Steps | Expected |
|---|---|---|
| Member tries to access `/users` | Login as member → Visit `/users` | Redirected with "permission" message |
| Member tries to access `/activity-logs` | Login as member → Visit URL | Redirected |
| Member tries to create project | Login as member → Visit `/projects/create` | Redirected |

---

## 4. Filter/Middleware Tests

| Test | What to Verify |
|---|---|
| `AuthFilter` | Redirects to `/login` when no session; Redirects and destroys session when user is inactive; Allows request when session is valid |
| `RoleFilter` | Passes through when no arguments; Redirects when role doesn't match `$arguments`; Not applied in any route (documentation-only) |

---

## 5. Database Tests

| Test | What to Verify |
|---|---|
| Soft deletes | Deleted user's `deleted_at` is set; Soft-deleted user not returned by `findAll()`; Can still be recovered manually |
| Cascade delete | Deleting a project removes its `project_members`; Deleting a project removes its tasks; Deleting a task removes its comments |
| Set null on delete | Deleting a user sets `tasks.assigned_to` to NULL; Deleting a user sets `activity_logs.user_id` to NULL |
| Unique constraints | Duplicate `project_id + user_id` in `project_members` throws error; Duplicate `username` or `email` in `users` throws error |
| Enum values | Invalid `status` value rejected; Invalid `priority` value rejected |

---

## 6. Security Tests

| Test | What to Verify |
|---|---|
| CSRF | POST without `csrf_test_name` returns 403; Valid CSRF token allows POST |
| XSS | `<script>alert(1)</script>` in project name is escaped in view |
| SQL injection | Malicious input in `email` parameter doesn't break query |
| Password hashing | Passwords stored as bcrypt, not plaintext; `password` field is hidden in entity serialization |
| Session fixation | Session ID changes after login |

---

## 7. Test Environment Setup

### Local (Docker)

```bash
# Create test database
docker exec modernhub-db mysql -u root -proot_secret -e "CREATE DATABASE modernhub_test;"
docker exec modernhub-db mysql -u root -proot_secret -e "GRANT ALL ON modernhub_test.* TO 'modernhub'@'%';"

# Run migrations on test DB
docker exec -e DB_NAME=modernhub_test modernhub-app php spark migrate

# Run tests
docker exec modernhub-app vendor/bin/phpunit
```

### CI/CD Pipeline

```yaml
# .github/workflows/test.yml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: modernhub_test
        ports:
          - 3306:3306
    steps:
      - uses: actions/checkout@v4
      - uses: php-actions/composer@v6
      - run: php spark migrate
        env:
          DB_HOST: 127.0.0.1
          DB_NAME: modernhub_test
      - run: vendor/bin/phpunit
```

---

## 8. Priority Matrix

| Priority | Area | Reason |
|---|---|---|
| 🔴 Critical | Auth filter, login/logout flow | Security boundary |
| 🔴 Critical | CSRF protection | Prevents request forgery |
| 🔴 Critical | Password hashing & verification | User data protection |
| 🟠 High | Role enforcement (admin/manager/member) | Data isolation |
| 🟠 High | Project/Task CRUD operations | Core functionality |
| 🟠 High | API endpoints return correct JSON | API consumers depend on it |
| 🟡 Medium | Activity logging on all mutations | Audit trail |
| 🟡 Medium | Soft delete behavior | Data recovery |
| 🟡 Medium | Cascade delete & FK constraints | Data integrity |
| 🟢 Low | Entity helper methods (badges, icons) | UI only, non-critical |
| 🟢 Low | Tailwind CSS classes | Visual, not functional |

---

## 9. Test Commands Quick Reference

```bash
# Run all tests
vendor/bin/phpunit

# Run a specific test class
vendor/bin/phpunit tests/app/Models/UserModelTest.php

# Run a specific test method
vendor/bin/phpunit --filter testFindByEmail

# Run with code coverage
vendor/bin/phpunit --coverage-html build/coverage

# Run migration refresh before tests
php spark migrate:refresh && vendor/bin/phpunit

# Run Playwright E2E tests
npx playwright test
```
