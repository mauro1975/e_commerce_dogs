# Allinea il database LOCALE a quello del SERVER (export VPS → import XAMPP).
# Esegui da PowerShell:  .\scripts\sync-db-from-server.ps1
#
# Prima sul server (PuTTY):
#   cd /var/www/progetto/e_commerce_dogs
#   grep ^DB_ .env
#   mysqldump -u UTENTE -p NOME_DATABASE > /tmp/e_commerce_dogs_from_server.sql
#
# Poi da Windows:
#   scp root@37.27.211.238:/tmp/e_commerce_dogs_from_server.sql .\backup\e_commerce_dogs_from_server.sql

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$BackupDir = Join-Path $ProjectRoot "backup"
$DumpRemote = Join-Path $BackupDir "e_commerce_dogs_from_server.sql"
$MysqlBin = "c:\xampp\mysql\bin\mysql.exe"
$DbName = "e_commerce_dogs"

if (-not (Test-Path $DumpRemote)) {
    Write-Host "Manca il dump: $DumpRemote" -ForegroundColor Yellow
    Write-Host "Scaricalo con scp dal server (vedi commenti in cima a questo script)."
    exit 1
}

if (-not (Test-Path $MysqlBin)) {
    Write-Host "MySQL XAMPP non trovato: $MysqlBin"
    exit 1
}

$stamp = Get-Date -Format "yyyyMMdd_HHmmss"
$localBackup = Join-Path $BackupDir "local_before_sync_$stamp.sql"
Write-Host "Backup locale in corso -> $localBackup"
& "c:\xampp\mysql\bin\mysqldump.exe" -u root --single-transaction $DbName | Out-File -Encoding utf8 $localBackup

Write-Host "Import dump server in $DbName ..."
cmd /c "`"$MysqlBin`" -u root $DbName < `"$DumpRemote`""
if ($LASTEXITCODE -ne 0) {
    Write-Host "Import fallito (codice $LASTEXITCODE)." -ForegroundColor Red
    exit $LASTEXITCODE
}

Write-Host "OK. Database locale allineato al dump del server." -ForegroundColor Green
Write-Host "In locale: php artisan config:clear && php artisan cache:clear"