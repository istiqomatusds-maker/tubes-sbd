@echo off
rem Tahap 6: bukti hak akses diuji dua arah, WITH GRANT OPTION, dan REVOKE
for /d %%i in (C:\laragon\bin\mysql\mysql-8*) do set BIN=%%i\bin

echo ===== 1. OPERATOR =====
call :uji operator_toko Operator#2026 BERHASIL "SELECT id_pelanggan, nama, kota FROM tubes_cek.pelanggan LIMIT 1"
call :uji operator_toko Operator#2026 DITOLAK  "SELECT no_hp FROM tubes_cek.pelanggan LIMIT 1"
call :uji operator_toko Operator#2026 BERHASIL "UPDATE tubes_cek.produk SET stok = stok WHERE id_produk = 1"
call :uji operator_toko Operator#2026 DITOLAK  "UPDATE tubes_cek.produk SET harga = harga WHERE id_produk = 1"
call :uji operator_toko Operator#2026 BERHASIL "UPDATE tubes_cek.pesanan SET status = status WHERE id_pesanan = 1"
call :uji operator_toko Operator#2026 DITOLAK  "DELETE FROM tubes_cek.pesanan WHERE id_pesanan = -1"
call :uji operator_toko Operator#2026 BERHASIL "START TRANSACTION; INSERT INTO tubes_cek.audit_log (nama_tabel, aksi, id_data, pelaku) VALUES ('uji', 'INSERT', 0, 'uji'); ROLLBACK"
call :uji operator_toko Operator#2026 DITOLAK  "SELECT * FROM tubes_cek.audit_log LIMIT 1"
pause
cls

echo ===== 2. MANAJER =====
call :uji manajer_toko Manajer#2026 BERHASIL "SELECT * FROM tubes_cek.v_laporan_bulanan ORDER BY bulan DESC LIMIT 3"
call :uji manajer_toko Manajer#2026 DITOLAK  "SELECT * FROM tubes_cek.users LIMIT 1"
call :uji manajer_toko Manajer#2026 BERHASIL "SELECT * FROM tubes_cek.v_pelanggan_publik LIMIT 2"
call :uji manajer_toko Manajer#2026 DITOLAK  "SELECT * FROM tubes_cek.pelanggan LIMIT 1"
call :uji manajer_toko Manajer#2026 BERHASIL "SELECT id_pesanan, tgl_pesan, status FROM tubes_cek.pesanan LIMIT 2"
call :uji manajer_toko Manajer#2026 DITOLAK  "SELECT jumlah FROM tubes_cek.pesanan LIMIT 1"
call :uji manajer_toko Manajer#2026 BERHASIL "SELECT nama_produk, stok FROM tubes_cek.produk LIMIT 2"
call :uji manajer_toko Manajer#2026 DITOLAK  "UPDATE tubes_cek.produk SET stok = stok WHERE id_produk = 1"
pause
cls

echo ===== 3. ADMIN =====
call :uji admin_toko Admin#2026 BERHASIL "SELECT COUNT(*) FROM tubes_cek.users"
call :uji admin_toko Admin#2026 BERHASIL "DELETE FROM tubes_cek.pesanan WHERE id_pesanan = -1"
call :uji admin_toko Admin#2026 DITOLAK  "CREATE TABLE tubes_cek.uji_admin (id INT)"
pause
cls

echo ===== 4. WITH GRANT OPTION =====
call :uji operator_toko Operator#2026 DITOLAK  "SELECT * FROM tubes_cek.v_laporan_bulanan LIMIT 1"
call :uji manajer_toko Manajer#2026 BERHASIL "GRANT SELECT ON tubes_cek.v_laporan_bulanan TO r_operator"
call :uji operator_toko Operator#2026 BERHASIL "SELECT * FROM tubes_cek.v_laporan_bulanan LIMIT 1"
call :uji manajer_toko Manajer#2026 BERHASIL "REVOKE SELECT ON tubes_cek.v_laporan_bulanan FROM r_operator"
pause
cls

echo ===== 5. REVOKE =====
call :uji operator_toko Operator#2026 BERHASIL "UPDATE tubes_cek.pesanan SET status = status WHERE id_pesanan = 1"
call :uji root "" BERHASIL "REVOKE UPDATE (status) ON tubes_cek.pesanan FROM r_operator"
call :uji operator_toko Operator#2026 DITOLAK  "UPDATE tubes_cek.pesanan SET status = status WHERE id_pesanan = 1"
echo.
echo --- hak dikembalikan seperti semula ---
call :uji root "" BERHASIL "GRANT UPDATE (status) ON tubes_cek.pesanan TO r_operator"
pause
exit /b

:uji
set "MYSQL_PWD=%~2"
echo.
echo [%1] harus %3
echo   %~4
"%BIN%\mysql" -u %1 -t -e "%~4"
if errorlevel 1 (echo   HASIL: DITOLAK) else (echo   HASIL: BERHASIL)
exit /b
