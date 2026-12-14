# Scarica public/images dal server in locale (allinea XAMPP al VPS).
# Uso: .\scripts\sync-images-from-server.ps1

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$Images = Join-Path $ProjectRoot "public\images"
$Backup = Join-Path $ProjectRoot ("backup\images_local_" + (Get-Date -Format "yyyyMMdd_HHmmss"))
$Host = "root@37.27.211.238"
$RemotePath = "/var/www/progetto/e_commerce_dogs/public/images"

Write-Host "Backup locale immagini in $Backup ..."
if (Test-Path $Images) {
    New-Item -ItemType Directory -Force -Path (Split-Path $Backup) | Out-Null
    Copy-Item -Recurse $Images $Backup
}

Write-Host "Download da ${Host}:${RemotePath} ..."
$Tmp = Join-Path $env:TEMP "images_from_server"
if (Test-Path $Tmp) { Remove-Item -Recurse -Force $Tmp }
scp -r "${Host}:${RemotePath}" $Tmp

if (-not (Test-Path $Images)) {
    New-Item -ItemType Directory -Force -Path $Images | Out-Null
}
# scp -r crea ...\images\images o ...\images con contenuto — normalizza
$src = if (Test-Path (Join-Path $Tmp "images")) { Join-Path $Tmp "images" } else { $Tmp }
Get-ChildItem $src | ForEach-Object { Copy-Item -Recurse -Force $_.FullName $Images }

Write-Host "OK: public/images allineato al server. Backup precedente: $Backup" -ForegroundColor Green