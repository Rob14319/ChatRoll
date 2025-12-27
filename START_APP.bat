@echo off
title ChatRoll - Starting Application
color 0A
echo.
echo ========================================
echo   CHATROLL - Starting Application
echo ========================================
echo.

set "CHATROLL_DIR=%~dp0"
set "FRONTEND_DIR=%CHATROLL_DIR%frontend"
set "BACKEND_DIR=%CHATROLL_DIR%backend"

echo Checking directories...
if not exist "%FRONTEND_DIR%" (
    echo ERROR: Frontend directory not found!
    pause
    exit /b 1
)
if not exist "%BACKEND_DIR%" (
    echo ERROR: Backend directory not found!
    pause
    exit /b 1
)

echo.
echo [1/4] Starting Backend Server...
start "ChatRoll Backend API" cmd /k "cd /d %BACKEND_DIR% && echo Starting Laravel Server... && php artisan serve"
timeout /t 3 /nobreak >nul

echo [2/4] Starting Frontend Server...
start "ChatRoll Frontend" cmd /k "cd /d %FRONTEND_DIR% && echo Starting Next.js Server... && npm run dev"
timeout /t 5 /nobreak >nul

echo.
echo ========================================
echo   Application Starting!
echo ========================================
echo.
echo Backend API: http://localhost:8000
echo Frontend App: http://localhost:3000
echo.
echo Opening browser in 3 seconds...
timeout /t 3 /nobreak >nul

start http://localhost:3000

echo.
echo ========================================
echo   All servers are running!
echo ========================================
echo.
echo Close this window to keep servers running.
echo To stop servers, close the individual windows.
echo.
pause

