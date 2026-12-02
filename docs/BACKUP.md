# KosKuy Database Backup

## Backup Script

Script `scripts/backup-db.php` creates timestamped SQL dumps in `storage/backups/`. Keeps last 7 days.

**Manual run:**
```bash
cd KosKuy
php scripts/backup-db.php
```

**Output:**
```
Backing up database to koskuy_backup_2026-12-02_143022.sql...
SUCCESS: Backup created (52784 bytes)
Deleted old backup: koskuy_backup_2026-11-25_020000.sql
```

## Automated Backup Setup

### Windows (Task Scheduler)

1. Open PowerShell as **Administrator**
2. Run:
```powershell
cd KosKuy/scripts
powershell -ExecutionPolicy Bypass -File setup-backup-task.ps1
```

Or create manually:
- Open **Task Scheduler** → **Create Task**
- **Name:** `KosKuy-Database-Backup`
- **Trigger:** Daily at 2:00 AM
- **Action:** Start a program
  - Program: `php` (or full path: `C:\Program Files\PHP\current\php.exe`)
  - Arguments: `scripts/backup-db.php`
  - Start in: `D:\Kuliah\Materi SMT 5\PKWU\KosKuy`
- **Run with highest privileges**

### Linux/macOS (Cron)

Add to crontab:
```bash
0 2 * * * cd /path/to/KosKuy && php scripts/backup-db.php >> logs/backup.log 2>&1
```

## Database Credentials

The script reads from `.env`:
- `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Uses `mysqldump` (must be in PATH or system installed)

## Storage Location

Backups stored in `storage/backups/`:
```
storage/backups/
├── koskuy_backup_2026-12-01_020000.sql
├── koskuy_backup_2026-12-02_020000.sql
└── ...
```

## Recovery

Restore from backup:
```bash
mysql -h [DB_HOST] -u [DB_USER] -p[DB_PASS] [DB_NAME] < backup.sql
```

Or via Laravel:
```bash
php artisan db:restore --file=storage/backups/koskuy_backup_2026-12-02_020000.sql
```

## Notes

- **Wasmer filesystem is ephemeral:** Database backups are essential. User uploads (`storage/app/public`) not backed up automatically.
- **Production:** Consider external storage (S3, Google Drive) for long-term backup retention.
- **Test restoration** periodically.
