# Copia public/images da XAMPP al server (allinea immagini sul VPS).
# Uso: .\scripts\sync-images-to-server.ps1
# Richiede: scp + SSH (password root@37.27.211.238)

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$Images = Join-Path $ProjectRoot "public\images"
$Host = "root@37.27.211.238"

if (-not (Test-Path $Images)) {
    Write-Host "Cartella non trovata: $Images"
    exit 1
}

Write-Host "Upload di $Images verso ${Host}:/tmp/images_locale ..."
scp -r $Images "${Host}:/tmp/images_locale"

Write-Host @'
Upload completato. Sul server (PuTTY) esegui:

  cd /var/www/progetto/e_commerce_dogs
  cp -a public/images public/images_backup 2>/dev/null || true
  rsync -a /tmp/images_locale/ public/images/
  chown -R www-data:www-data public/images 2>/dev/null || true
  find public/images -type d -exec chmod 755 {} \;
  find public/images -type f -exec chmod 644 {} \;

Se rsync non c'e':
  cp -a /tmp/images_locale/. public/images/

'@ -ForegroundColor Cyan