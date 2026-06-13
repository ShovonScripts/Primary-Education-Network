<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class StorageBackupCommand extends Command
{
    protected $signature = 'backup:storage
                            {--disk=local : Target storage disk}
                            {--source=public : Source disk to backup}';

    protected $description = 'Backup uploaded files and storage contents';

    public function handle(): int
    {
        $disk = $this->option('disk');
        $source = $this->option('source');
        $timestamp = now()->format('Y-m-d_H-i-s');
        $filename = "storage_backup_{$timestamp}.zip";
        $backupPath = "backups/storage/{$filename}";

        $this->info("Creating storage backup from [{$source}] disk...");

        $sourcePath = Storage::disk($source)->path('');
        $tempFile = storage_path("app/temp_{$filename}");

        if (!class_exists('ZipArchive')) {
            $this->error('ZipArchive extension is required for storage backup');
            return Command::FAILURE;
        }

        $zip = new \ZipArchive();
        if ($zip->open($tempFile, \ZipArchive::CREATE) !== true) {
            $this->error('Failed to create zip archive');
            return Command::FAILURE;
        }

        $files = Storage::disk($source)->allFiles();
        $count = 0;

        foreach ($files as $file) {
            $fullPath = Storage::disk($source)->path($file);
            if (is_file($fullPath)) {
                $zip->addFile($fullPath, $file);
                $count++;
            }
        }

        $zip->close();

        if ($count === 0) {
            $this->warn('No files found to backup');
            unlink($tempFile);
            return Command::SUCCESS;
        }

        $contents = file_get_contents($tempFile);
        Storage::disk($disk)->put($backupPath, $contents);
        unlink($tempFile);

        $size = Storage::disk($disk)->size($backupPath);
        $this->info("Backup saved: {$backupPath} ({$count} files, " . $this->formatBytes($size) . ")");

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
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
