@echo off
cd /d "%~dp0"
start "" http://127.0.0.1:8010
"C:\developer\php\php-8.5.13\php.exe" artisan serve --port=8010
pause
