#!/usr/bin/env php
<?php

/**
 * Database Backup Script for Wasmer Deployment
 * Usage: php scripts/backup-db.php
 * 
 * Creates timestamped SQL dump in storage/backups/
 * Run via cron or manual trigger
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$backupDir = storage_path('backups');
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$timestamp = date('Y-m-d_His');
$filename = "koskuy_backup_{$timestamp}.sql";
$filepath = "{$backupDir}/{$filename}";

$host = env('DB_HOST');
$database = env('DB_DATABASE');
$username = env('DB_USERNAME');
$password = env('DB_PASSWORD');

if (!$host || !$database || !$username) {
    echo "ERROR: Missing DB credentials in .env\n";
    exit(1);
}

$command = sprintf(
    'mysqldump -h%s -u%s -p%s %s > %s 2>&1',
    escapeshellarg($host),
    escapeshellarg($username),
    escapeshellarg($password),
    escapeshellarg($database),
    escapeshellarg($filepath)
);

echo "Backing up database to {$filename}...\n";
exec($command, $output, $exitCode);

if ($exitCode !== 0) {
    echo "FAILED: " . implode("\n", $output) . "\n";
    exit(1);
}

$size = filesize($filepath);
echo "SUCCESS: Backup created ({$size} bytes)\n";

// Clean old backups (keep last 7 days)
$files = glob("{$backupDir}/koskuy_backup_*.sql");
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, 7) as $old) {
    unlink($old);
    echo "Deleted old backup: " . basename($old) . "\n";
}

exit(0);
