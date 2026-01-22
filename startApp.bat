@echo off
cd /d %~dp0

REM Reset DB and Seed
call php artisan migrate:fresh --seed

REM Start Laravel server
start cmd /k "php artisan serve"

REM Start npm
start cmd /k "npm run dev"

echo "site : http://127.0.0.1:8000/login"