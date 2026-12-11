@echo off
rem uji singkat 30 detik, untuk memastikan semuanya jalan
cd /d "%~dp0"
for /d %%i in (C:\apache-jmeter*) do set JM=%%i\bin\jmeter.bat
curl -s http://localhost/tubes/jmeter/buat_csv.php
echo.
if exist hasil\coba rmdir /s /q hasil\coba
if exist hasil\coba.jtl del hasil\coba.jtl
if not exist hasil mkdir hasil
call "%JM%" -n -t rencana.jmx -Jcari=1 -Jlaporan=1 -Jlogin=1 -Jtulis=1 -Jdurasi=30 -l hasil\coba.jtl -e -o hasil\coba
pause
