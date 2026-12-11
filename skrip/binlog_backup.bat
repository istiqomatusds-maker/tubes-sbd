<# :
@echo off
powershell -NoProfile -ExecutionPolicy Bypass -Command "iex (Get-Content -Raw -LiteralPath '%~f0')"
if "%~1"=="" pause
exit /b
#>
# Incremental backup: tutup binary log yang sedang dipakai, lalu salin yang sudah selesai
$ErrorActionPreference = 'Stop'
$bin = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { (Get-ChildItem 'C:\laragon\bin\mysql\mysql-8*\bin' | Select-Object -Last 1).FullName }
$dir = if ($env:BINLOG_DIR) { $env:BINLOG_DIR } else { 'D:\backup_tubes\binlog' }
$kon = @('-u', 'root')
if ($env:MYSQL_SOCK) { $kon += "--socket=$($env:MYSQL_SOCK)" }
function sql($q) { & "$bin/mysql" @kon -N -B -r -e $q; if ($LASTEXITCODE) { throw "query gagal: $q" } }

New-Item -ItemType Directory -Force $dir | Out-Null
sql 'FLUSH BINARY LOGS'
$folder = Split-Path (sql 'SELECT @@log_bin_basename') -Parent
$semua = @(sql 'SHOW BINARY LOGS' | ForEach-Object { ($_ -split "`t")[0] })
$batas = (Get-Date).AddDays(-7)

# file terakhir masih aktif, jadi tidak ikut disalin
$baru = 0
foreach ($nama in ($semua | Select-Object -SkipLast 1)) {
    $asal = Get-Item -LiteralPath (Join-Path $folder $nama)
    $tujuan = Join-Path $dir $nama
    if ($asal.LastWriteTime -ge $batas -and -not (Test-Path -LiteralPath $tujuan)) {
        Copy-Item -LiteralPath $asal.FullName -Destination $tujuan
        $baru++
    }
}

# rotasi: salinan yang lebih tua dari 7 hari dihapus
Get-ChildItem (Join-Path $dir 'binlog.*') | Where-Object { $_.LastWriteTime -lt $batas } | Remove-Item

$pesan = "$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss') binlog disalin: $baru file ke $dir"
Add-Content -LiteralPath (Join-Path $dir 'binlog_log.txt') -Value $pesan
Write-Host $pesan
