# Meeting Minutes Management System

Laravel 13 (PHP 8.5) + Blade + Tailwind + MySQL 8.4, running in Docker via Laravel Sail.
No PHP, Composer, Node or MySQL is needed on the host — only Docker.

## Windows setup

Step-by-step command-line instructions are in **[SETUP.md](SETUP.md)**. You only need Git and Docker Desktop.

## Linux / macOS (or developers)

```bash
./vendor/bin/sail up -d                         # start app + MySQL
./vendor/bin/sail artisan migrate:fresh --seed  # (re)create tables with demo data
./vendor/bin/sail npm run build                 # build CSS/JS (or `npm run dev` while editing views)
```

Open http://localhost:8080 — demo login: `demo@example.com` / `password`
(second account: `colleague@example.com` / `password`).

Stop with `./vendor/bin/sail down`.

## Tests (report Chapter 6, TC01–TC07)

```bash
./vendor/bin/sail artisan test
```

Project test cases are in `tests/Feature/MeetingMinutesTest.php`.

## Rules

- Every logged-in user can view all meetings; only the creator can edit/delete them or manage their action items.
- Minutes marked **Final** are locked against editing; their action items can still be completed/reopened.
- Deleting a meeting deletes its action items.

## Fresh clone

`vendor/` is not committed, so install dependencies once with Docker:

```bash
cp .env.example .env
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:latest composer install
./vendor/bin/sail up -d && ./vendor/bin/sail artisan key:generate && ./vendor/bin/sail npm install
```
