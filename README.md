# Meeting Minutes Management System

Laravel 13 (PHP 8.5) + Blade + Tailwind + MySQL 8.4, running in Docker via Laravel Sail.
No PHP, Composer, Node or MySQL is needed on the host — only Docker.

## Windows: one-click setup

1. Install **[Docker Desktop](https://www.docker.com/products/docker-desktop/)** (free), open it once and wait until it says *Engine running*.
2. Open **[setup.bat](https://github.com/DiabloVolfair/MeetingMinutes/blob/main/setup.bat)**, click the **Download raw file** button (↓ icon, top-right of the file), then double-click the downloaded file.
   If Windows shows *"Windows protected your PC"*, click **More info → Run anyway**.
3. Wait for *Setup complete!* (first time: about 10–20 minutes). The app opens at http://localhost:8080 —
   login `demo@example.com` / `password`.

Run `setup.bat` again any time to **start, stop, update, reset demo data or uninstall**.
The app is installed in `C:\Users\<you>\MeetingMinutes`.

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
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app -w /app composer:latest composer install
cp .env.example .env
./vendor/bin/sail up -d && ./vendor/bin/sail artisan key:generate && ./vendor/bin/sail npm install
```
