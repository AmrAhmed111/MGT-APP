# MGT: client and project management panel

An admin panel for a small agency or freelancer: clients, projects, tasks, categories and team accounts, with roles and permissions. Built on **Laravel 12** and **Filament 4**.

![stack](https://img.shields.io/badge/Laravel-12-FF2D20) ![stack](https://img.shields.io/badge/Filament-4-F59E0B) ![stack](https://img.shields.io/badge/PHP-8.2+-777BB4)

## Features

- **Clients**: name, email, phone, address, active or inactive status.
- **Projects**: client, category, start and end dates, cover image, status (pending, on hold, in progress, completed, cancelled).
- **Tasks**: project, category, assigned user, priority (low, medium, high), due date, image, status.
- **Categories**: one table for both project and task categories, typed by an enum.
- **Roles and permissions**: Filament Shield on top of a policy per model (Category, Client, Project, Task, User, Role).
- **Dashboard widgets**: recent projects, recent tasks and a system overview.
- **Audit columns**: every client, project and task records `created_by` and `updated_by`.
- **Demo data**: factories and a seeder that generate 10 categories, clients, projects and tasks.

## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 12, PHP 8.2+ |
| Admin UI | Filament 4 |
| Permissions | bezhansalleh/filament-shield 4 |
| Database | MySQL or SQLite |
| Front-end build | Vite |
| Tests | Pest |

## Data model

| Table | Key columns |
| --- | --- |
| `clients` | name, email (unique), phone, address, status (active, in_active), created_by, updated_by |
| `projects` | name, description, start_date, end_date, img, status, client_id, category_id, created_by, updated_by |
| `tasks` | name, description, img, status, priority, due_date, assigned_user_id, project_id, category_id, created_by, updated_by |
| `categories` | name, type (project, task), description |
| `users` + Shield tables | accounts, roles, permissions |

Projects and tasks share the same status enum: `pending`, `on_hold`, `in_progress`, `completed`, `cancelled`.

## Getting started

```bash
git clone https://github.com/AmrAhmed111/MGT-APP.git
cd MGT-APP
```

The repo ships a `setup` composer script that does the whole first run:

```bash
composer run setup
```

Or step by step:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Set the database in `.env` before migrating. MySQL:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mgt
DB_USERNAME=root
DB_PASSWORD=
```

SQLite works too: create `database/database.sqlite` and set `DB_CONNECTION=sqlite`.

## Create your login

The seeder does not create a user (that line is commented out in `DatabaseSeeder`), so make one:

```bash
php artisan make:filament-user
```

Then open `http://127.0.0.1:8000/admin` and sign in. The `/` route redirects there.

## Roles and permissions

Policies are generated for each model and Shield stores roles and permissions in the `permission_tables` migration. If you add resources or models, rebuild the permission set:

```bash
php artisan shield:generate --all
```

## Project structure

```
app/
  Filament/
    Resources/     # Categories, Clients, Projects, Tasks, Users
    Widgets/       # RecentProjects, RecentTasks, SystemOverView
  Models/          # Category, Client, Project, Task, User
  Policies/        # one policy per model
  Providers/Filament/AdminPanelProvider.php   # panel id "admin", path /admin
database/
  migrations/      # clients, projects, tasks, categories, permission tables
  seeders/DatabaseSeeder.php
```

## Next steps

- Task board view (drag between statuses) on top of the current table lists.
- Client portal so a client can follow their own project without seeing the panel.
- Activity log for the audit columns instead of only the last editor.
