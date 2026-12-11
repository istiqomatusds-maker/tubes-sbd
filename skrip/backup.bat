@echo off
rem Full backup tubes_cek, disimpan di D:\backup_tubes
for /d %%i in (C:\laragon\bin\mysql\mysql-8*) do set BIN=%%i\bin
set TUJUAN=D:\backup_tubes
if not exist %TUJUAN% mkdir %TUJUAN%
for /f %%t in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set TGL=%%t
set FILE=%TUJUAN%\full_%TGL%.sql
for /f %%s in ('powershell -NoProfile -Command "[DateTimeOffset]::Now.ToUnixTimeSeconds()"') do set MULAI=%%s

"%BIN%\mysqldump.exe" -u root --single-transaction --routines --triggers --flush-logs --source-data=2 --databases tubes_cek --result-file="%FILE%"
if errorlevel 1 (
  echo BACKUP GAGAL
  if "%1"=="" pause
  exit /b 1
)

for /f %%s in ('powershell -NoProfile -Command "[DateTimeOffset]::Now.ToUnixTimeSeconds()"') do set SELESAI=%%s
set /a LAMA=SELESAI-MULAI
for %%f in ("%FILE%") do set UKURAN=%%~zf
echo %TGL% ^| %FILE% ^| %UKURAN% byte ^| %LAMA% detik>> %TUJUAN%\backup_log.txt
echo.
echo BACKUP BERHASIL
echo File   : %FILE%
echo Ukuran : %UKURAN% byte
echo Lama   : %LAMA% detik

rem rotasi: hapus backup yang umurnya lebih dari 7 hari
forfiles /p %TUJUAN% /m full_*.sql /d -7 /c "cmd /c del @path" 2>nul
if "%1"=="" pause
