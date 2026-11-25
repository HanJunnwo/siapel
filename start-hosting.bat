@echo off
title Siapel Local Hosting Runner
echo ========================================================
echo       MEMULAI HOSTING LOKAL SIAPEL UNTUK HP
echo ========================================================
echo [1/2] Menjalankan Server Laravel (Port 8000)...
start "Laravel Server (Siapel)" cmd /k "cd /d D:\siapel && php artisan serve --host=127.0.0.1 --port=8000"

echo [2/2] Menjalankan Cloudflare Tunnel HTTPS...
timeout /t 3 >nul
start "Cloudflare Tunnel (Siapel)" cmd /k "cd /d D:\siapel && cloudflared.exe tunnel --url http://127.0.0.1:8000"

echo.
echo ========================================================
echo Berhasil! Kedua terminal telah dijalankan.
echo Silakan lihat jendela "Cloudflare Tunnel" dan copy link:
echo https://xxxx-xxxx.trycloudflare.com
echo lalu buka link tersebut di browser HP Anda.
echo ========================================================
pause
