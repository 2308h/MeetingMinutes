# Meeting Minutes – Setup on Windows (command line)

You only need **Git** and **Docker Desktop**. PHP, MySQL and Node all run inside Docker.
Type the commands one line at a time, and wait for each one to finish before you type the next.

> **Command Prompt or PowerShell?** If the line where you type starts with `PS` (for example `PS C:\Users\you>`),
> you are in **PowerShell**. That's fine: almost every command is the same. Only the `docker run ... composer install`
> command is different, and both versions are shown below.
> (Or type `cmd` and press Enter to switch to Command Prompt.)

---

## 0. One-time installs

1. Install **Git for Windows**: https://git-scm.com/download/win (keep the default options).
2. Install **Docker Desktop**: https://www.docker.com/products/docker-desktop/
   Restart the PC if the installer asks you to.
3. Open Docker Desktop and wait until it says **Engine running**.

Open a **new** Command Prompt and check that both work:

```bat
git --version
docker --version
docker info
```

If `docker info` shows an error, Docker Desktop is not running yet. Open it, wait for *Engine running*, and try again.

---

## 1. Download the project

```bat
cd %USERPROFILE%
git clone https://github.com/DiabloVolfair/MeetingMinutes.git
cd MeetingMinutes
```

All the commands below are run **inside this `MeetingMinutes` folder**.

## 2. Create the settings file

```bat
copy .env.example .env
```

## 3. Install the PHP packages (inside Docker)

Command Prompt:

```bat
docker run --rm -v "%cd%:/app" -w /app composer:latest composer install --no-interaction --ignore-platform-reqs
```

PowerShell (line starts with `PS`):

```powershell
docker run --rm -v "${PWD}:/app" -w /app composer:latest composer install --no-interaction --ignore-platform-reqs
```

This takes a few minutes. When it finishes, you will have a `vendor` folder.

## 4. Build and start the containers

```bat
docker compose up -d --build
```

The first time takes 5–15 minutes. Then check that both containers are up:

```bat
docker compose ps
```

Wait until `mysql` shows **(healthy)**. Run `docker compose ps` again after 10–20 seconds if it doesn't yet.

## 5. Create the app key and the database with demo data

```bat
docker compose exec -u sail laravel.test php artisan key:generate
docker compose exec -u sail laravel.test php artisan migrate:fresh --seed
```

If the second command says *Connection refused*, MySQL is still starting. Wait 30 seconds and run it again.

## 6. Build the page styles

```bat
docker compose exec -u sail laravel.test npm ci --no-bin-links
docker compose exec -u sail laravel.test node node_modules/vite/bin/vite.js build
```

## 7. Open the app

Go to **http://localhost:8080**

| Account   | Email                   | Password   |
|-----------|-------------------------|------------|
| Demo      | `demo@example.com`      | `password` |
| Colleague | `colleague@example.com` | `password` |

Setup is done. 🎉

---

## Everyday use

Open Docker Desktop first, then in Command Prompt:

```bat
cd %USERPROFILE%\MeetingMinutes
```

| What you want | Command |
|---|---|
| Start the app | `docker compose up -d` |
| Stop the app (data is kept) | `docker compose stop` |
| Reset to fresh demo data (deletes everything you entered) | `docker compose exec -u sail laravel.test php artisan migrate:fresh --seed` |

### Update to the latest version

(In PowerShell, use the PowerShell version of the `composer install` line from step 3.)

```bat
git pull
docker run --rm -v "%cd%:/app" -w /app composer:latest composer install --no-interaction --ignore-platform-reqs
docker compose up -d --build
docker compose exec -u sail laravel.test php artisan migrate --force
docker compose exec -u sail laravel.test npm ci --no-bin-links
docker compose exec -u sail laravel.test node node_modules/vite/bin/vite.js build
```

### Uninstall

```bat
cd ~\MeetingMinutes
docker compose down -v
cd ~
```

Then delete the `MeetingMinutes` folder in File Explorer.

```bat
```

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `error during connect` / `docker daemon is not running` | Open Docker Desktop and wait for **Engine running**. |
| `Bind for 0.0.0.0:8080 failed: port is already allocated` | Another program is using port 8080. Open `.env` in Notepad and change it to `APP_PORT=8081` and `APP_URL=http://localhost:8081`. Then run `docker compose up -d` and open http://localhost:8081 |
| Same error for port `33061` or `51730` | Change `FORWARD_DB_PORT` or `VITE_PORT` in `.env` to any free number, then run `docker compose up -d`. |
| `"%cd%" includes invalid characters for a local volume name` | You are in PowerShell. Use the PowerShell version of the step 3 command (`${PWD}` instead of `%cd%`). |
| `The "WWWGROUP" variable is not set` | The `.env` file is missing. Repeat step 2. |
| `vendor/laravel/sail/runtimes/8.5` not found | Step 3 didn't finish. Run it again. |
| `Vite manifest not found` on the page | Run the two commands in step 6. |
| `No application encryption key has been specified` | Run the first command in step 5. |
| Page shows an error about the database | Run `docker compose ps`. If `mysql` is not running, run `docker compose up -d`, wait 30 seconds and refresh. |

If something still fails, send a screenshot of the **full** Command Prompt window, including the command you typed.
