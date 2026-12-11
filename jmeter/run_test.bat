@echo off
cd /d "%~dp0"
for /d %%i in (C:\apache-jmeter*) do set JM=%%i\bin\jmeter.bat
if not exist akun.csv curl -s http://localhost/tubes/jmeter/buat_csv.php
del status_mysql.txt 2>nul
curl -s -o nul "http://localhost/tubes/jmeter/status.php?tahap=awal"

rem nama  cari laporan login tulis detik
call :uji load_20     14  2  2  2 300
call :uji stress_10    7  1  1  1 120
call :uji stress_25   17  3  2  3 120
call :uji stress_50   35  5  5  5 120
call :uji stress_100  70 10 10 10 120
call :uji stress_200 140 20 20 20 120
echo.
echo SELESAI. Hasil ada di folder hasil
pause
exit /b

:uji
echo.
echo ===== %1 =====
if not exist hasil mkdir hasil
if exist hasil\%1 rmdir /s /q hasil\%1
if exist hasil\%1.jtl del hasil\%1.jtl
call "%JM%" -n -t rencana.jmx -Jcari=%2 -Jlaporan=%3 -Jlogin=%4 -Jtulis=%5 -Jdurasi=%6 -l hasil\%1.jtl -e -o hasil\%1
curl -s -o nul "http://localhost/tubes/jmeter/status.php?tahap=%1"
exit /b
