# AcadeamiaScholl – Academic Management System

AcadeamiaScholl is a web-based academic management application developed with Laravel. It helps educational institutions organize academic activities and manage student results.

## Features

- **Course planning:** Organize course schedules and academic timetables.
- **Student report cards:** Generate student report cards in printable PDF format.
- **Academic records:** Generate examination records (procès-verbaux) according to academic level, field of study, and subject.

## Technologies

- PHP
- Laravel
- HTML5
- CSS3
- JavaScript
- Bootstrap
- MySQL
- PDF Generation: barryvdh/laravel-dompdf

## Installation and Setup

Follow these steps to run the project locally on Windows.

### 1. Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- [Composer](https://getcomposer.org/)
- [Git](https://git-scm.com/)
- Visual Studio Code or another code editor

### 2. Clone the repository

Open a terminal in your XAMPP `htdocs` directory and run:

```bash
git clone https://github.com/AndersonDev-code/acadeamiaScholl.git
```

Move into the project directory:

```bash
cd acadeamiaScholl
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Configure the environment

Create your local environment file:

```bash
copy .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 5. Create the database

1. Open the XAMPP Control Panel.
2. Start MySQL.
3. Open [phpMyAdmin](http://localhost/phpmyadmin).
4. Create a database named `academia_school_db`.

### 6. Configure database credentials

Open the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=academia_school_db
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the credentials if your local MySQL configuration is different.

### 7. Run database migrations

Execute:

```bash
php artisan migrate
```

Laravel will create the database tables using the project's migration files.

### 8. Start the development server

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

## Git Collaboration Workflow

If you are collaborating with other developers, use the following commands:

**Get the latest changes:**

```bash
git pull
```

**Save your changes locally:**

```bash
git add .
git commit -m "Describe your changes"
```

**Push your changes to GitHub:**

```bash
git push
```

If new database migrations have been added, run:

```bash
php artisan migrate
```

```markdown
## Security Notice

The database seeders contain demonstration accounts and default passwords.

These credentials are intended for local testing only. Never use them in a production environment. Change all default passwords before deploying the application.

## Author

Penda Anderson

GitHub: [AndersonDev-code](https://github.com/AndersonDev-code/)
