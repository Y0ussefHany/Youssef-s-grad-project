@echo off
title Code Vortex Library Server
echo ============================================
echo   Code Vortex Library System
echo ============================================
echo.
echo  Starting server at: http://localhost:8000
echo  Press Ctrl+C to stop
echo.
echo  MySQL database: library_system
echo  Make sure MySQL is running first!
echo  Import database/setup.sql if first time.
echo.
echo  Admin login:  admin / password
echo  User login:   youssef / password
echo.
echo  Admin panel:  http://localhost:8000/public/admin/books.html
echo ============================================
echo.
start http://localhost:8000
php -S localhost:8000 router.php
pause
