@echo off
cd /d "C:\laravel project\edrak"

start "Laravel Server" cmd /k php -S 127.0.0.1:55000 -t public

start "Vite Server" cmd /k npm run dev

timeout /t 3

start http://127.0.0.1:55000