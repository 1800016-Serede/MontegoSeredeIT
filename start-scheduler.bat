@echo off
REM Run Laravel Scheduler - Keep this window open for automatic price refresh
REM Prices will refresh every 6 hours automatically

cd /d %~dp0
echo Starting Laravel Scheduler...
echo Prices will refresh automatically every 6 hours.
echo Keep this window open or set up Windows Task Scheduler.
echo.
php artisan schedule:work
