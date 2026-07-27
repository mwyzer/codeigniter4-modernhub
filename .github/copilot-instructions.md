# ModernHub - Project & Task Management Dashboard

## Overview
ModernHub is a web-based Project & Task Management System built with CodeIgniter 4, featuring MVC pattern, modern UI/UX with Tailwind CSS, REST API, authentication, and role-based authorization.

## Tech Stack
- PHP 8.1+
- CodeIgniter 4.5
- MySQL/MariaDB
- Tailwind CSS (CDN)
- Remix Icons

## Architecture
- MVC Pattern
- REST API endpoints under `/api/`
- Role-based access control (admin, manager, member)
- Activity logging system
- Soft deletes for users, projects, and tasks

## Database Tables
- `users` - User accounts with roles (admin, manager, member)
- `projects` - Project management
- `project_members` - Project-user membership
- `tasks` - Task management per project
- `task_comments` - Comments on tasks
- `activity_logs` - System activity tracking

## Key Routes
- `/login`, `/register` - Authentication
- `/dashboard` - Dashboard with analytics
- `/projects` - Project CRUD
- `/projects/{id}/tasks` - Task management
- `/users` - User management (admin/manager)
- `/activity-logs` - Activity logs (admin only)
- `/api/*` - REST API endpoints

## Setup Instructions
1. Install PHP 8.1+ and Composer
2. Run `composer install`
3. Create MySQL database `modernhub`
4. Copy `.env` and configure database settings
5. Run `php spark migrate`
6. Run `php spark db:seed DatabaseSeeder`
7. Run `php spark serve`

## Default Credentials
- Admin: admin@modernhub.dev / admin123
- Manager: manager@modernhub.dev / manager123
- Member: member@modernhub.dev / member123
