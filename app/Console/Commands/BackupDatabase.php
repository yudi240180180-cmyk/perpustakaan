<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup-database';
    protected $description = 'Membuat backup database dalam format .sql';

    public function handle()
    {
        $dbName = env('DB_DATABASE');
        $dbUser = env('DB_USERNAME');
        $dbPass = env('DB_PASSWORD');
        $dbHost = env('DB_HOST', '127.0.0.1');

        $backupPath = storage_path('app/backups');

        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0755, true);
        }

        $fileName = 'backup-' . $dbName . '-' . now()->format('Y-m-d_H-i-s') . '.sql';
        $fullPath = $backupPath . DIRECTORY_SEPARATOR . $fileName;

        // Path mysqldump untuk Windows (Laragon/XAMPP), sesuaikan jika perlu
        $mysqldumpPath = $this->findMysqldumpPath();

        $passwordPart = $dbPass ? "-p{$dbPass}" : '';
        $command = "\"{$mysqldumpPath}\" -h {$dbHost} -u {$dbUser} {$passwordPart} {$dbName} > \"{$fullPath}\"";

        exec($command, $output, $returnVar);

        if ($returnVar === 0 && File::exists($fullPath) && File::size($fullPath) > 0) {
            $this->info("Backup berhasil dibuat: {$fileName}");

            // Hapus backup lebih dari 7 hari supaya storage tidak penuh
            $this->cleanOldBackups($backupPath);
        } else {
            $this->error('Backup gagal. Pastikan path mysqldump sudah benar.');
        }
    }

    private function findMysqldumpPath(): string
    {
        // Sesuaikan path ini dengan lokasi instalasi MySQL/XAMPP/Laragon kamu
        $possiblePaths = [
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe',
            'mysqldump', // kalau sudah ada di PATH environment variable
        ];

        foreach ($possiblePaths as $path) {
            if ($path === 'mysqldump' || File::exists($path)) {
                return $path;
            }
        }

        return 'mysqldump';
    }

    private function cleanOldBackups(string $path): void
    {
        $files = File::files($path);
        foreach ($files as $file) {
            if (now()->diffInDays(now()->createFromTimestamp($file->getMTime())) > 7) {
                File::delete($file);
            }
        }
    }
}