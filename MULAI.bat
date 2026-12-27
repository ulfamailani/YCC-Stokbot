@echo off
cd /d "%~dp0"
echo === StokBot: pemasangan otomatis ===
php -r "exit(PHP_VERSION_ID<80200?1:0);"
if errorlevel 1 (
  echo PHP harus versi 8.2 atau lebih baru. Versi Anda:
  php -v
  pause
  exit /b 1
)
del /q bootstrap\cache\packages.php bootstrap\cache\services.php >nul 2>&1
if not exist vendor\autoload.php (
  echo Memasang paket dengan Composer, tunggu beberapa menit...
  call composer install --no-interaction
  if errorlevel 1 (
    echo.
    echo GAGAL saat composer install. Foto/salin pesan di atas lalu kirim ke Claude.
    pause
    exit /b 1
  )
)
if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64" .env >nul || call php artisan key:generate --force
if not exist database\database.sqlite type nul > database\database.sqlite
call php artisan config:clear >nul 2>&1
call php artisan migrate --seed --force
if errorlevel 1 (
  echo.
  echo GAGAL saat membuat database. Pastikan extension pdo_sqlite aktif di C:\xampp\php\php.ini
  pause
  exit /b 1
)
echo.
echo Selesai. Membuka http://127.0.0.1:8000
echo Login: admin@stokbot.test  /  password
echo Tutup jendela ini untuk menghentikan aplikasi.
start "" http://127.0.0.1:8000
php artisan serve
pause
