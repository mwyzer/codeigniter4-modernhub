# ModernHub — REST API Reference

## Base URL

```
http://localhost:8080/api
```

All API endpoints require authentication. Requests must include the session cookie from a prior login (CSRF token is **not** required for API endpoints).

## Authentication

The `auth` filter runs on all `/api/*` routes. You must:

1. **Log in** via `POST /login` with `email` and `password`
2. **Include session cookie** (`modernhub_session`) in all subsequent requests

No token-based auth is implemented — the API uses cookie-based sessions.

---

## Response Format

All responses are JSON.

### Success

```json
{
  "status": "success",
  "data": { ... }
}
```

### Error

```json
{
  "status": "error",
  "message": "Human-readable error description"
}
```

### Status Codes

| Code | Meaning |
|---|---|
| `200` | OK |
| `201` | Created (after POST) |
| `400` | Bad request / validation failed |
| `404` | Resource not found |
| `500` | Server error |

---

## Projects

### `GET /api/projects`

List all projects. **Admin** sees all projects; other roles see only projects they own or are members of.

**Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Website Redesign",
      "description": "Full redesign of the company website",
      "status": "active",
      "priority": "high",
      "start_date": "2026-06-01",
      "end_date": "2026-08-30",
      "created_by": 1,
      "created_at": "2026-06-01T10:00:00",
      "updated_at": "2026-06-15T14:30:00"
    }
  ]
}
```

---

### `GET /api/projects/{id}`

Get a single project with member count.

**Response includes:** `member_count`

---

### `POST /api/projects`

Create a new project.

**Request body (JSON):**
```json
{
  "name": "Website Redesign",
  "description": "Full redesign of the company website",
  "status": "planning",
  "priority": "high",
  "start_date": "2026-07-01",
  "end_date": "2026-09-30"
}
```

**Required fields:** `name`

**Optional fields:** `description`, `status`, `priority`, `start_date`, `end_date`

**`status` values:** `planning`, `active`, `on_hold`, `completed`, `cancelled`

**`priority` values:** `low`, `medium`, `high`, `urgent`

**Response (201):**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "message": "Project created successfully."
  }
}
```

---

### `PUT /api/projects/{id}`

Update a project. Send only the fields you want to change.

**Request body (JSON):**
```json
{
  "name": "Updated Name",
  "status": "active"
}
```

**Response (200):**
```json
{
  "status": "success",
  "data": {
    "message": "Project updated successfully."
  }
}
```

---

### `DELETE /api/projects/{id}`

Soft-delete a project.

**Response (200):**
```json
{
  "status": "success",
  "data": {
    "message": "Project deleted successfully."
  }
}
```

---

### `GET /api/projects/{id}/tasks`

Get all tasks for a project.

**Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "project_id": 1,
      "title": "Design homepage mockup",
      "description": "Create Figma mockup for the new homepage",
      "status": "todo",
      "priority": "high",
      "assigned_to": 2,
      "created_by": 1,
      "due_date": "2026-07-15",
      "completed_at": null,
      "created_at": "2026-07-01T10:00:00",
      "updated_at": "2026-07-01T10:00:00"
    }
  ]
}
```

---

## Tasks

### `GET /api/tasks/{id}`

Get a single task with assigned user and creator details.

**Response includes:** `assigned_to_name`, `assigned_to_username`, `created_by_name`

---

### `POST /api/tasks`

Create a new task.

**Request body (JSON):**
```json
{
  "project_id": 1,
  "title": "Design homepage mockup",
  "description": "Create Figma mockup for new homepage",
  "status": "todo",
  "priority": "medium",
  "assigned_to": 2,
  "due_date": "2026-07-15"
}
```

**Required fields:** `project_id`, `title`

**Optional fields:** `description`, `status`, `priority`, `assigned_to`, `due_date`

**`status` values:** `todo`, `in_progress`, `review`, `done`

**Response (201):**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "message": "Task created successfully."
  }
}
```

---

### `PUT /api/tasks/{id}`

Update a task. Sending `status: "done"` auto-sets `completed_at`; changing away from `done` clears it.

**Request body (JSON):**
```json
{
  "title": "Revised task name",
  "status": "in_progress",
  "priority": "high"
}
```

---

### `DELETE /api/tasks/{id}`

Soft-delete a task.

---

## Dashboard

### `GET /api/dashboard/stats`

Get aggregated dashboard statistics. Response varies by role.

**Response (admin):**
```json
{
  "status": "success",
  "data": {
    "projects": {
      "total": 5,
      "active": 3,
      "completed": 1,
      "on_hold": 1
    },
    "tasks": {
      "total": 12,
      "todo": 4,
      "in_progress": 5,
      "review": 1,
      "done": 2
    },
    "users": {
      "total": 8,
      "new_this_month": 2
    },
    "upcoming": [
      {
        "id": 3,
        "title": "Fix login bug",
        "due_date": "2026-07-15",
        "project_name": "Website Redesign"
      }
    ]
  }
}
```

---

## Web Endpoints (HTML)

These are the main HTML-rendered routes for browser interaction:

| Method | URL | Purpose |
|---|---|---|
| `GET` | `/login` | Login form |
| `POST` | `/login` | Submit login |
| `GET` | `/register` | Registration form |
| `POST` | `/register` | Submit registration |
| `GET` | `/logout` | Logout |
| `GET` | `/dashboard` | Dashboard |
| `GET` | `/projects` | List projects |
| `GET/POST` | `/projects/create` / `/projects/store` | Create project |
| `GET/POST` | `/projects/{id}/edit` / `/projects/{id}/update` | Edit project |
| `DELETE` | `/projects/{id}/delete` | Delete project |
| `GET` | `/projects/{id}` | Project detail |
| `GET` | `/projects/{id}/members` | Manage members |
| `POST` | `/projects/{id}/members/add` | Add member |
| `DELETE` | `/projects/{id}/members/remove/{userId}` | Remove member |
| `GET` | `/projects/{id}/tasks` | List tasks |
| `GET/POST` | `/projects/{id}/tasks/create` / `/projects/{id}/tasks/store` | Create task |
| `GET/POST` | `/tasks/{id}/edit` / `/tasks/{id}/update` | Edit task |
| `DELETE` | `/tasks/{id}/delete` | Delete task |
| `GET` | `/tasks/{id}` | Task detail |
| `POST` | `/tasks/{id}/status` | AJAX status update |
| `POST` | `/tasks/{id}/comments` | Add comment |
| `GET` | `/users` | List users (admin/manager) |
| `GET/POST` | `/users/create` / `/users/store` | Create user |
| `GET/POST` | `/users/{id}/edit` / `/users/{id}/update` | Edit user |
| `DELETE` | `/users/{id}/delete` | Delete user |
| `GET` | `/activity-logs` | Activity logs (admin only) |

> Web endpoints **require CSRF token** in POST/DELETE requests. API endpoints do not.
