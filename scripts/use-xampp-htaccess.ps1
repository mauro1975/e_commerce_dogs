# Dopo git pull in locale: ripristina .htaccess per XAMPP (Alias /e_commerce_dogs).
Copy-Item -Force (Join-Path $PSScriptRoot "..\public\.htaccess.xampp") (Join-Path $PSScriptRoot "..\public\.htaccess")
Write-Host "public/.htaccess -> versione XAMPP (RewriteBase /e_commerce_dogs/)" -ForegroundColor Green