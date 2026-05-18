# Task Manager Project

## GitHub Repository
Paste your GitHub link here

---

## Setup Instructions

### Install Dependencies

```bash
composer install
npm install
```

### Copy Environment File

```bash
cp .env.example .env
```

### Generate Application Key

```bash
php artisan key:generate
```

### Create Database

Create a database named:

```txt
task_manager
```

### Update .env File

```env
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### Run Migrations

```bash
php artisan migrate
```

### Run Project

```bash
php artisan serve
```

### Start Vite

Open another terminal:

```bash
npm run dev
```

### Open Browser

```txt
http://127.0.0.1:8000
```

The application runs successfully without errors.