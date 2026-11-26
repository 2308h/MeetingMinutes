@echo off
setlocal EnableExtensions
title Meeting Minutes - Setup

rem ======================================================================
rem  Meeting Minutes Management System - one-click setup for Windows
rem
rem  Double-click this file. It will:
rem    1. check that Docker Desktop is installed and running
rem    2. download the app from GitHub into %USERPROFILE%\MeetingMinutes
rem    3. install everything inside Docker (PHP, MySQL, Node - nothing on Windows)
rem    4. create the database with demo data and open the app in your browser
rem
rem  Run it again later to Start / Stop / Update / Reset / Uninstall.
rem  Only requirement: Docker Desktop (free) - https://www.docker.com/products/docker-desktop/
rem ======================================================================

set "REPO_ZIP_URL=https://github.com/DiabloVolfair/MeetingMinutes/archive/refs/heads/main.zip"
set "ZIP_FOLDER=MeetingMinutes-main"
set "APP_DIR=%USERPROFILE%\MeetingMinutes"
set "MARKER=%APP_DIR%\storage\app\setup-complete.txt"
set "COMPOSE_PROJECT_NAME=meetingminutes"

echo.
echo  ==========================================
echo    Meeting Minutes Management System
echo  ==========================================
echo.

call :check_docker || goto :end

if exist "%MARKER%" goto :menu
goto :install


rem ----------------------------------------------------------------------
:menu
call :read_port
echo  The app is installed in: %APP_DIR%
echo.
echo    1. Start the app and open it in the browser
echo    2. Stop the app
echo    3. Update to the latest version from GitHub
echo    4. Reset demo data  (deletes everything you entered)
echo    5. Uninstall        (removes the app and its database)
echo    6. Exit
echo.
choice /c 123456 /n /m "  Choose 1-6: "
if errorlevel 6 goto :end
if errorlevel 5 goto :uninstall
if errorlevel 4 goto :reset
if errorlevel 3 goto :update
if errorlevel 2 goto :stop
goto :start


rem ----------------------------------------------------------------------
:install
echo  First-time setup. This downloads about 1-2 GB and can take 10-20 minutes.
echo  Please keep this window open until it says the app is ready.
echo.

echo  [1/6] Downloading the app from GitHub...
call :download || goto :fail

echo  [2/6] Choosing a free port...
set "APP_PORT=8080"
call :find_free_port || goto :fail
echo        The app will run on http://localhost:%APP_PORT%

echo  [3/6] Installing PHP packages (inside Docker)...
call :bootstrap || goto :fail

echo  [4/6] Building and starting the containers (the first time is slow)...
cd /d "%APP_DIR%"
docker compose up -d --build
if errorlevel 1 goto :fail
call :wait_for_db || goto :fail

echo  [5/6] Creating the database with demo data...
docker compose exec -T -u sail laravel.test php artisan migrate:fresh --seed --force
if errorlevel 1 goto :fail

echo  [6/6] Building the page styles...
call :build_assets || goto :fail

> "%MARKER%" echo Setup completed on %DATE% %TIME%
call :open_app
echo.
echo  ==========================================
echo    Setup complete!
echo  ==========================================
call :show_login
goto :end


rem ----------------------------------------------------------------------
:start
echo  Starting the app...
cd /d "%APP_DIR%"
docker compose up -d
if errorlevel 1 goto :fail
call :wait_for_db || goto :fail
call :open_app
call :show_login
goto :end


rem ----------------------------------------------------------------------
:stop
echo  Stopping the app...
cd /d "%APP_DIR%"
docker compose stop
echo  Stopped. Your data is kept. Run this file again to start it.
goto :end


rem ----------------------------------------------------------------------
:update
echo  Updating to the latest version (your data is kept)...
echo  [1/5] Downloading...
call :download || goto :fail
echo  [2/5] Installing PHP packages...
call :bootstrap || goto :fail
echo  [3/5] Restarting the containers...
cd /d "%APP_DIR%"
docker compose up -d --build
if errorlevel 1 goto :fail
call :wait_for_db || goto :fail
echo  [4/5] Updating the database...
docker compose exec -T -u sail laravel.test php artisan migrate --force
if errorlevel 1 goto :fail
echo  [5/5] Building the page styles...
call :build_assets || goto :fail
call :open_app
echo  Update complete.
goto :end


rem ----------------------------------------------------------------------
:reset
echo.
echo  This deletes ALL meetings, action items and accounts, and loads fresh demo data.
choice /c YN /m "  Are you sure"
if errorlevel 2 goto :end
cd /d "%APP_DIR%"
docker compose up -d
if errorlevel 1 goto :fail
call :wait_for_db || goto :fail
docker compose exec -T -u sail laravel.test php artisan migrate:fresh --seed --force
if errorlevel 1 goto :fail
echo  Demo data restored.
call :show_login
goto :end


rem ----------------------------------------------------------------------
:uninstall
echo.
echo  This removes the app folder %APP_DIR%
echo  and its database. Everything you entered will be lost. This cannot be undone.
choice /c YN /m "  Are you sure"
if errorlevel 2 goto :end
cd /d "%APP_DIR%"
docker compose down -v
cd /d "%USERPROFILE%"
rmdir /s /q "%APP_DIR%"
echo  Uninstalled. You can delete this setup file too, or run it again to reinstall.
echo  To free about 1 GB more, delete the "sail-8.5/app" and "mysql" images in Docker Desktop, Images.
goto :end


rem ======================================================================
rem  Helpers
rem ======================================================================

:check_docker
where docker >nul 2>&1
if errorlevel 1 (
    echo  Docker Desktop is not installed.
    echo.
    echo  1. Install Docker Desktop from the page that is opening now.
    echo     Keep the default options. Restart the PC if the installer asks.
    echo  2. Open Docker Desktop once and wait until it says "Engine running".
    echo  3. Run this file again.
    start "" "https://www.docker.com/products/docker-desktop/"
    exit /b 1
)
docker info >nul 2>&1
if not errorlevel 1 exit /b 0

echo  Docker Desktop is not running. Trying to start it...
if exist "%ProgramFiles%\Docker\Docker\Docker Desktop.exe" start "" "%ProgramFiles%\Docker\Docker\Docker Desktop.exe"
set /a TRIES=0
:check_docker_wait
set /a TRIES+=1
if %TRIES% gtr 60 (
    echo.
    echo  Docker did not start. Open Docker Desktop yourself, wait until it says
    echo  "Engine running", then run this file again.
    exit /b 1
)
call :sleep 5
docker info >nul 2>&1
if errorlevel 1 goto :check_docker_wait
echo  Docker is running.
echo.
exit /b 0


:download
set "MM_URL=%REPO_ZIP_URL%"
set "MM_ZIP=%TEMP%\MeetingMinutes-download.zip"
set "MM_EXTRACT=%TEMP%\MeetingMinutes-download"
powershell -NoProfile -ExecutionPolicy Bypass -Command "$ErrorActionPreference='Stop'; $ProgressPreference='SilentlyContinue'; [Net.ServicePointManager]::SecurityProtocol=[Net.SecurityProtocolType]::Tls12; if (Test-Path $env:MM_EXTRACT) { Remove-Item $env:MM_EXTRACT -Recurse -Force }; Invoke-WebRequest -Uri $env:MM_URL -OutFile $env:MM_ZIP -UseBasicParsing; Expand-Archive -Path $env:MM_ZIP -DestinationPath $env:MM_EXTRACT -Force"
if errorlevel 1 (
    echo  Download failed. Check your internet connection and try again.
    exit /b 1
)
rem Copy over the app folder, keeping the local settings and installed packages.
robocopy "%MM_EXTRACT%\%ZIP_FOLDER%" "%APP_DIR%" /E /XD vendor node_modules /XF .env /NFL /NDL /NJH /NJS /NP >nul
if errorlevel 8 (
    echo  Could not copy the files into %APP_DIR%
    exit /b 1
)
rmdir /s /q "%MM_EXTRACT%" >nul 2>&1
del /q "%MM_ZIP%" >nul 2>&1
exit /b 0


:find_free_port
netstat -ano | findstr /r /c:":%APP_PORT% .*LISTENING" >nul
if errorlevel 1 exit /b 0
set /a APP_PORT+=1
if %APP_PORT% gtr 8099 (
    echo  Ports 8080-8099 are all busy. Close some programs and try again.
    exit /b 1
)
goto :find_free_port


:bootstrap
rem Runs inside a temporary PHP container: creates .env (first time only),
rem installs PHP packages into vendor\, and generates the app key.
docker run --rm -v "%APP_DIR%:/app" -w /app composer:latest sh -c "set -e; if [ ! -f .env ]; then cp .env.example .env; sed -i -e 's#^APP_PORT=.*#APP_PORT=%APP_PORT%#' -e 's#^APP_URL=.*#APP_URL=http://localhost:%APP_PORT%#' .env; printf '\nWWWUSER=1000\nWWWGROUP=1000\nFORWARD_DB_PORT=33061\nVITE_PORT=51730\n' >> .env; fi; composer install --no-interaction --prefer-dist --no-progress --ignore-platform-reqs; grep -q '^APP_KEY=base64' .env || php artisan key:generate --force"
if errorlevel 1 exit /b 1
call :read_port
exit /b 0


:wait_for_db
echo        Waiting for the database to be ready...
set /a TRIES=0
:wait_for_db_loop
set /a TRIES+=1
docker compose exec -T mysql mysqladmin ping -h 127.0.0.1 -uroot -ppassword --silent >nul 2>&1
if not errorlevel 1 exit /b 0
if %TRIES% gtr 60 (
    echo  The database did not start within 3 minutes.
    exit /b 1
)
call :sleep 3
goto :wait_for_db_loop


:build_assets
rem --no-bin-links avoids symlinks, which can fail on Windows folders shared with Docker.
docker compose exec -T -u sail laravel.test npm ci --no-audit --no-fund --no-bin-links
if errorlevel 1 exit /b 1
docker compose exec -T -u sail laravel.test node node_modules/vite/bin/vite.js build
exit /b %errorlevel%


:read_port
set "APP_PORT=8080"
if exist "%APP_DIR%\.env" for /f "tokens=2 delims==" %%p in ('findstr /b /c:"APP_PORT=" "%APP_DIR%\.env"') do set "APP_PORT=%%p"
exit /b 0


:open_app
rem Wait (up to ~1 minute) for the web server to answer, then open the browser.
where curl.exe >nul 2>&1
if errorlevel 1 goto :open_app_now
set /a TRIES=0
:open_app_wait
set /a TRIES+=1
curl.exe -s -o nul "http://localhost:%APP_PORT%/login" >nul 2>&1
if not errorlevel 1 goto :open_app_now
if %TRIES% gtr 20 goto :open_app_now
call :sleep 3
goto :open_app_wait
:open_app_now
start "" "http://localhost:%APP_PORT%"
exit /b 0


:show_login
echo.
echo    Open:      http://localhost:%APP_PORT%
echo    Email:     demo@example.com
echo    Password:  password
echo.
echo    (Second demo account: colleague@example.com / password)
echo    Run this file again to stop, update, reset or uninstall the app.
echo.
exit /b 0


:sleep
ping -n %~1 127.0.0.1 >nul
exit /b 0


rem ----------------------------------------------------------------------
:fail
echo.
echo  ------------------------------------------
echo   Something went wrong (see the messages above).
echo   - Make sure Docker Desktop is open and says "Engine running".
echo   - Check your internet connection.
echo   - Then run this file again; it continues where it stopped.
echo  ------------------------------------------

:end
echo.
pause
endlocal
