# 🎰 Lucky Game Application

## How to Run the Application

Follow these steps to set up and run the project locally:

### 1. Clone the repository

```bash
git clone https://github.com/MelnykPavlo/luckygame.git
cd luckygame
```

### 2. Install dependencies

Make sure you have [Composer](https://getcomposer.org/) installed.

```bash
composer install
```

### 3. Copy the environment file

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure the `.env` file

Open `.env` and set up:

- `APP_URL` (default: `http://127.0.0.1:8000`).

### 6. Create the SQLite database file

If it does not already exist, create an empty file:

```bash
touch database/database.sqlite

```

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Start the local development server

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```
