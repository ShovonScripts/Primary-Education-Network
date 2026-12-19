<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'backup:database
                            {--disk=local : Storage disk to save backup}
                            {--compress : Compress with gzip}';

    protected $description = 'Create a database backup dump';

    public function handle(): int
    {
        $disk = $this->option('disk');
        $compress = $this->option('compress');
        $timestamp = now()->format('Y-m-d_H-i-s');
        $filename = "db_backup_{$timestamp}.sql".($compress ? '.gz' : '');
        $backupPath = "backups/database/{$filename}";

        $this->info('Creating database backup...');

        $db = config('database.connections.mysql');
        $host = $db['host'];
        $port = $db['port'];
        $database = $db['database'];
        $username = $db['username'];
        $password = $db['password'];

        $tempSqlFile = storage_path("app/temp_db_backup_{$timestamp}.sql");

        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s %s %s > %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $password ? '--password='.escapeshellarg($password) : '',
            escapeshellarg($database),
            escapeshellarg($tempSqlFile)
        );

        if ($compress) {
            $command .= ' && gzip '.escapeshellarg($tempSqlFile);
            $tempFile = "{$tempSqlFile}.gz";
        } else {
            $tempFile = $tempSqlFile;
        }

        $exitCode = 0;
        $output = [];
        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            $this->error('Backup failed: '.implode("\n", $output));

            return Command::FAILURE;
        }

        $contents = file_get_contents($tempFile);
        Storage::disk($disk)->put($backupPath, $contents);
        unlink($tempFile);

        $size = Storage::disk($disk)->size($backupPath);
        $this->info("Backup saved: {$backupPath} (".$this->formatBytes($size).')');

        return Command::SUCCESS;
    }

    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
