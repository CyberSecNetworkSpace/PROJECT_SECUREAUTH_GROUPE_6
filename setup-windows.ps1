# SecureAuth - installation locale Windows (PowerShell 5.1+)
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

function Require-Command([string]$Name, [string]$Hint) {
    if (-not (Get-Command $Name -ErrorAction SilentlyContinue)) {
        throw "$Name est introuvable. $Hint"
    }
}
function Invoke-Step([string]$Label, [scriptblock]$Command) {
    Write-Host "`n==> $Label" -ForegroundColor Cyan
    & $Command
    if ($LASTEXITCODE -ne 0) { throw "Échec de l'étape : $Label (code $LASTEXITCODE)" }
}

try {
    Require-Command 'php' 'Installe PHP 8.2+ et active les extensions PDO SQLite, SQLite3, OpenSSL, Mbstring, Fileinfo et Ctype.'
    Require-Command 'composer' 'Installe Composer : https://getcomposer.org/download/'
    Require-Command 'npm' 'Installe Node.js LTS : https://nodejs.org/'
    $phpVersion = [version](php -r 'echo PHP_VERSION;')
    if ($phpVersion -lt [version]'8.2') { throw "PHP 8.2 minimum requis ; version détectée : $phpVersion" }
    $modules = php -m
    foreach ($extension in @('pdo_sqlite','sqlite3','openssl','mbstring','fileinfo')) {
        if ($modules -notcontains $extension) { throw "Extension PHP manquante : $extension. Active-la dans php.ini puis relance le script." }
    }

    @('database','storage/framework/cache','storage/framework/sessions','storage/framework/views','storage/logs','bootstrap/cache') | ForEach-Object {
        New-Item -ItemType Directory -Force -Path $_ | Out-Null
    }
    if (-not (Test-Path 'database/database.sqlite')) { New-Item -ItemType File -Path 'database/database.sqlite' | Out-Null }
    if (-not (Test-Path '.env')) { Copy-Item '.env.example' '.env' }

    Invoke-Step 'Installation des dépendances PHP' { composer install --no-interaction --prefer-dist }
    if (-not (Select-String -Path '.env' -Pattern '^APP_KEY=base64:.+' -Quiet)) {
        Invoke-Step 'Génération de la clé de chiffrement (uniquement si nécessaire)' { php artisan key:generate --force }
    }
    Invoke-Step 'Nettoyage du cache Laravel' { php artisan optimize:clear }
    Invoke-Step 'Création/mise à jour de la base SQLite' { php artisan migrate --force }
    Invoke-Step 'Installation des dépendances JavaScript' { npm install --no-audit --no-fund }
    Invoke-Step 'Compilation des ressources' { npm run build }

    Write-Host "`nInstallation terminée." -ForegroundColor Green
    Write-Host 'Pour démarrer : .\start-windows.ps1'
    Write-Host 'Puis ouvrir : http://127.0.0.1:8000'
} catch {
    Write-Host "`nInstallation interrompue : $_" -ForegroundColor Red
    Write-Host 'Corrige le prérequis indiqué puis relance setup-windows.ps1.'
    exit 1
}
