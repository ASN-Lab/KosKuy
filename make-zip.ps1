# PowerShell script untuk membuat ZIP produksi KosKuy
# Run: .\make-zip.ps1

$ErrorActionPreference = "Stop"

Write-Host "Preparing KosKuy production ZIP..." -ForegroundColor Cyan

# Step 1: Clean up
Write-Host "1. Removing node_modules..." -ForegroundColor Yellow
if (Test-Path "node_modules") {
    Remove-Item -Recurse -Force "node_modules"
}

# Step 2: Composer install (production)
Write-Host "2. Installing Composer dependencies (no-dev)..." -ForegroundColor Yellow
composer install --no-dev --optimize-autoloader

# Step 3: Build assets
Write-Host "3. Building frontend assets..." -ForegroundColor Yellow
npm run build

# Step 4: Clear cache files
Write-Host "4. Clearing cache..." -ForegroundColor Yellow
if (Test-Path "storage\framework\cache") {
    Remove-Item -Recurse -Force "storage\framework\cache\*"
}
if (Test-Path "storage\framework\sessions") {
    Remove-Item -Recurse -Force "storage\framework\sessions\*"
}
if (Test-Path "storage\framework\views") {
    Remove-Item -Recurse -Force "storage\framework\views\*"
}
if (Test-Path "storage\logs\*.log") {
    Remove-Item -Force "storage\logs\*.log"
}
if (Test-Path "bootstrap\cache\*.php") {
    Remove-Item -Force "bootstrap\cache\*.php"
}

# Step 5: Create ZIP
Write-Host "5. Creating ZIP archive..." -ForegroundColor Green
$zipName = "koskuy-production-$(Get-Date -Format 'yyyyMMdd-HHmm').zip"

# Exclude patterns
$exclude = @(
    ".git\*",
    ".gitignore",
    ".env",
    ".env.example",
    ".env.production",
    "node_modules\*",
    "storage\logs\*.log",
    "storage\framework\cache\*",
    "storage\framework\sessions\*",
    "storage\framework\views\*",
    "bootstrap\cache\*.php",
    ".phpunit.result.cache",
    ".vscode\*",
    ".idea\*",
    "docs\*",
    "*.md",
    "README.md",
    "DEPLOYMENT.md",
    "make-zip.ps1",
    "tests\*"
)

# Add all files except excluded
Compress-Archive -Path * -DestinationPath $zipName -CompressionLevel Optimal -Update

Write-Host "`n✅ ZIP created: $zipName" -ForegroundColor Green
Write-Host "Size: $([math]::Round((Get-Item $zipName).Length / 1MB, 2)) MB" -ForegroundColor White
Write-Host "`nReady to upload to Wasmer Edge via Dashboard ZIP upload." -ForegroundColor Cyan