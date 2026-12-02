# Setup Windows Task Scheduler for Daily Database Backup
# Run as Administrator: powershell -ExecutionPolicy Bypass -File setup-backup-task.ps1

$taskName = "KosKuy-Database-Backup"
$scriptPath = Join-Path $PSScriptRoot "backup-db.php"
$phpPath = "php" # Assumes PHP in PATH; adjust if needed: "C:\Program Files\PHP\current\php.exe"

# Check if task exists
$existingTask = Get-ScheduledTask -TaskName $taskName -ErrorAction SilentlyContinue

if ($existingTask) {
    Write-Host "Task '$taskName' already exists. Removing..." -ForegroundColor Yellow
    Unregister-ScheduledTask -TaskName $taskName -Confirm:$false
}

# Create trigger: daily at 2:00 AM
$trigger = New-ScheduledTaskTrigger -Daily -At "02:00"

# Create action: run PHP script
$action = New-ScheduledTaskAction -Execute $phpPath -Argument $scriptPath -WorkingDirectory (Split-Path $scriptPath)

# Create task settings
$settings = New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable

# Register task
Register-ScheduledTask -TaskName $taskName -Trigger $trigger -Action $action -Settings $settings -Description "Daily backup of KosKuy database (2:00 AM)" -RunLevel Highest

Write-Host "✓ Task '$taskName' created successfully!" -ForegroundColor Green
Write-Host "  Runs daily at 2:00 AM" -ForegroundColor Cyan
Write-Host "  Backups saved to: $(Resolve-Path '../storage/backups')" -ForegroundColor Cyan
Write-Host ""
Write-Host "To test manually: php $scriptPath" -ForegroundColor Yellow
