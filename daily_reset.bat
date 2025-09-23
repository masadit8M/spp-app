@echo off
REM Daily Reset Batch File for Windows Task Scheduler
REM This file should be scheduled to run daily at 11:59 PM

echo Starting Daily Reset Process...
echo Date: %date%
echo Time: %time%

REM Change to the application directory
cd /d "C:\xampp\htdocs\spp-app"

REM Run the PHP script
"C:\xampp\php\php.exe" cron_daily_reset.php

REM Check if the script ran successfully
if %errorlevel% equ 0 (
    echo Daily reset completed successfully!
) else (
    echo Daily reset failed with error code: %errorlevel%
)

REM Log the execution
echo Daily reset executed at %date% %time% >> daily_reset.log

pause
