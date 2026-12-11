<# :
@echo off
powershell -NoProfile -ExecutionPolicy Bypass -Command "iex (Get-Content -Raw -LiteralPath '%~f0')"
pause
exit /b
#>
# Recovery tubes_cek: restore full backup, lalu putar ulang binary log (PITR)
$ErrorActionPreference = 'Stop'
$bin = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { (Get-ChildItem 'C:\laragon\bin\mysql\mysql-8*\bin' | Select-Object -Last 1).FullName }
$dir = if ($env:BACKUP_DIR) { $env:BACKUP_DIR } else { 'D:\backup_tubes' }
$kon = @('-u', 'root')
if ($env:MYSQL_SOCK) { $kon += "--socket=$($env:MYSQL_SOCK)" }
function sql($q) { & "$bin/mysql" @kon -N -B -e $q; if ($LASTEXITCODE) { throw "query gagal: $q" } }

$jam = [Diagnostics.Stopwatch]::StartNew()

# 1. backup terbaru dan posisi binlog yang tercatat di dalamnya
$full = Get-ChildItem (Join-Path $dir 'full_*.sql') | Sort-Object Name | Select-Object -Last 1
$kepala = (Get-Content -LiteralPath $full.FullName -TotalCount 60) -join "`n"
if ($kepala -notmatch "(?:SOURCE|MASTER)_LOG_FILE='([^']+)', (?:SOURCE|MASTER)_LOG_POS=(\d+)") { throw 'posisi binlog tidak ada di file backup' }
$awalFile = $Matches[1]; $awalPos = $Matches[2]
Write-Host "Full backup : $($full.Name)  (binlog $awalFile posisi $awalPos)"

# 2. cari kejadian DROP TABLE pesanan
$semua = sql 'SHOW BINARY LOGS' | ForEach-Object { ($_ -split "`t")[0] }
$urut = @($semua | Where-Object { $_ -ge $awalFile })
$dipakai = @(); $stop = $null
foreach ($f in $urut) {
    $dipakai += $f
    $kena = sql "SHOW BINLOG EVENTS IN '$f'" | Where-Object { $_ -match 'DROP TABLE (`tubes_cek`\.)?`pesanan`' } | Select-Object -First 1
    if ($kena) { $stop = ($kena -split "`t")[1]; break }
}
if (-not $stop) { throw 'kejadian DROP TABLE pesanan tidak ditemukan di binlog, tidak ada yang diubah' }
Write-Host "Bencana     : DROP TABLE di $($dipakai[-1]) posisi $stop"

# 3. ambil perubahan antara backup dan bencana
$folder = Split-Path (sql 'SELECT @@log_bin_basename') -Parent
$jalur = @($dipakai | ForEach-Object { Join-Path $folder $_ })
$pitr = Join-Path $dir 'pitr.sql'
& "$bin/mysqlbinlog" --start-position=$awalPos --stop-position=$stop --database=tubes_cek "--result-file=$pitr" @jalur
if ($LASTEXITCODE) { throw 'mysqlbinlog gagal' }

# 4. restore full backup, lalu terapkan perubahannya
foreach ($file in @($full.FullName, $pitr)) {
    Write-Host "Memulihkan  : $(Split-Path $file -Leaf) ..."
    $p = $file -replace '\\', '/'
    & "$bin/mysql" @kon --default-character-set=utf8mb4 -e "source $p"
    if ($LASTEXITCODE) { throw "gagal memulihkan $file" }
}
$jam.Stop()

# 5. bukti
Write-Host ''
Write-Host 'RECOVERY SELESAI'
Write-Host "RTO (lama pemulihan): $([math]::Round($jam.Elapsed.TotalSeconds, 1)) detik"
Write-Host "Jumlah pesanan      : $(sql 'SELECT COUNT(*) FROM tubes_cek.pesanan')"
Write-Host "Checksum            : $((sql 'CHECKSUM TABLE tubes_cek.pesanan') -replace '^\S+\s+', '')"
