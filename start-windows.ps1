$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (-not (Test-Path 'vendor/autoload.php')) { throw 'Dépendances absentes : exécute d’abord .\setup-windows.ps1' }
php artisan serve --host=127.0.0.1 --port=8000
