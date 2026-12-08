# IVM Personal Task Manager

IVM.tools is a Laravel web app for organizing tasks and personal finances. Sign in to manage your own tasks, schedules, categories, budgets, and reminders.

## Features

### Tasks

- Create, edit, complete, and remove tasks.
- Set due dates, priorities, and statuses: pending, in progress, and completed.
- Organize tasks with categories, tags, and subtasks.
- Search and filter tasks by status, priority, category, tag, or date.
- Set daily, weekly, monthly, or yearly recurrence.
- Add reminders and view overdue, today's, and upcoming tasks.
- View tasks on the dashboard and calendar.

### Finance

- Record income and expenses with dates, descriptions, and categories.
- Choose common finance categories or add a new one.
- View monthly income, expenses, balance, and transaction totals.
- Review daily spending and spending by category, including a pie chart.
- Set monthly category budgets and track remaining amounts.

### Account and exports

- Register and sign in to a personal account.
- Manage profile details, light or dark theme, and reminder preferences.
- Receive in-app notifications for reminders.
- Export tasks as PDF, Excel (`.xlsx`), or CSV.
- See a responsive layout and an IVM intro animation that plays once per browser session. The intro respects reduced-motion settings.

## Screenshots

### Dashboard

![Dashboard displaying Ivan's task overview](./screenshots/dashboard.png)

### Task manager

![Task manager displaying the task list and filters](./screenshots/tasks.png)

## Technology

- Laravel 12
- PHP 8.2+
- MySQL or MariaDB
- Blade, HTML, CSS, and JavaScript
- Eloquent ORM
- PHPUnit
- Dompdf for PDF exports

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL or MariaDB
- Git

## Setup on Windows

Clone the repository and install PHP dependencies:

```powershell
git clone https://github.com/15-hrs/Personal-Task-manager.git
Set-Location Personal-Task-manager
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Create a MySQL or MariaDB database named `task_manager`. Update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and load the demo account and sample data:

```powershell
php artisan migrate --seed
```

Start the development server:

```powershell
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Sign in with the demo account:

```text
Email:    demo@taskline.test
Password: password
```

For scheduled reminders during development, run this command in a second terminal:

```powershell
php artisan schedule:work
```

## Tests

Run the test suite with:

```powershell
php artisan test
```

## Database overview

| Table | Purpose |
| --- | --- |
| `users` | User accounts, theme, and reminder preferences |
| `tasks` | Task details, status, due date, priority, recurrence, and reminder timestamps |
| `categories` and `tags` | Task organization |
| `subtasks` | Steps belonging to a task |
| `reminders` and `notifications` | Scheduled reminders and in-app notices |
| `finance_transactions` | Income and expense records |
| `finance_budgets` | Monthly spending limits by category |

Task, category, tag, reminder, notification, and finance data belong to their user account.

## Project structure

```text
app/
  Http/Controllers/   Request handling
  Models/             Eloquent models
  Services/           Application services
database/
  migrations/         Database schema
  seeders/            Demo account and sample data
public/
  css/                Application styles
  js/                 Application and intro scripts
resources/views/      Blade templates
routes/
  web.php             Web routes
  console.php         Scheduled tasks
tests/
  Feature/            Feature tests
```

## Project information

- **Project code:** WST21-PM-2026-SF
- **Student:** Maramara, Ivan L.
- **Program:** BSIT 2nd Year, Section 7
