@echo off
echo Setting up storage link for Windows...

REM Remove existing storage directory/link
if exist "public\storage" rmdir /s /q "public\storage"

REM Try to create symbolic link (requires admin)
mklink /D "public\storage" "storage\app\public" 2>nul

REM If symbolic link failed, copy directory instead
if not exist "public\storage" (
    echo Symbolic link failed, copying directory instead...
    xcopy "storage\app\public" "public\storage" /E /I /Y
    echo Storage setup completed with directory copy
) else (
    echo Storage setup completed with symbolic link
)

pause
