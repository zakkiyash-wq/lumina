@echo off
title Lumina AI Makeup Assistant
echo Starting Lumina AI...
echo.
echo ===================================================
echo   Lumina - AI Makeup & Beauty Advisor
echo   Powered by OpenRouter | PHP Desktop
echo ===================================================
echo.
echo [1/2] Starting Local Server...
start /B "C:\xampp\php\php.exe" -S localhost:8000 -t . router.php
echo Server started at http://localhost:8000
echo.
echo [2/2] Opening Application...
timeout /t 2 >nul
start http://localhost:8000
echo.
echo App is running! Do not close this window while using the app.
echo To exit, press Ctrl+C or close this window.
pause
