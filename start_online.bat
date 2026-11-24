@echo off
title SIAPEL - Cloudflare Online Tunnel
echo ========================================================
echo   SIAPEL DISKOMINFO SUMUT - ONLINE VIA CLOUDFLARE
echo ========================================================
echo.
echo Menjalankan Cloudflare Tunnel ke http://127.0.0.1:8000...
echo Pastikan 'php artisan serve' Anda sudah aktif di terminal lain!
echo.
cloudflared.exe tunnel --url http://127.0.0.1:8000
pause
