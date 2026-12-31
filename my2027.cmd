@echo off
rem Sans argument : demarre l'application. Avec arguments : lance une commande artisan.
setlocal
cd /d "%~dp0"
set "PHP_EXT=-d extension=pdo_sqlite -d extension=sqlite3"
if not "%~1"=="" (php %PHP_EXT% artisan %*) & if not "%~1"=="" exit /b
echo My 2027 : http://127.0.0.1:8000  (Ctrl+C pour arreter)
cd public
php %PHP_EXT% -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
