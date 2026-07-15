<?php

namespace App\Console\Commands;

use App\Models\Backup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class BackupRunCommand extends Command
{
    protected $signature = 'backup:run';

    protected $description = 'Run database backup and record result in backups table';

    public function handle(): int
    {
        $filename = 'backup-'.now()->format('Y-m-d-His');
        $disk = 'local';

        $backup = Backup::create([
            'filename' => $filename,
            'disk' => $disk,
            'size_bytes' => 0,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        try {
            $destinationDir = storage_path('app/backups');
            File::ensureDirectoryExists($destinationDir);

            $connection = Config::get('database.default');
            $driver = Config::get("database.connections.{$connection}.driver");

            if ($driver === 'sqlite') {
                $source = Config::get("database.connections.{$connection}.database");
                $filename = $filename.'.sqlite';
                $destination = $destinationDir.DIRECTORY_SEPARATOR.$filename;

                if (! File::exists($source)) {
                    throw new \RuntimeException("Database file not found: {$source}");
                }

                File::copy($source, $destination);
            } else {
                $filename = $filename.'.sql';
                $destination = $destinationDir.DIRECTORY_SEPARATOR.$filename;

                $args = [
                    'mysqldump',
                    '--host='.Config::get("database.connections.{$connection}.host"),
                    '--port='.Config::get("database.connections.{$connection}.port", 3306),
                    '--user='.Config::get("database.connections.{$connection}.username"),
                    Config::get("database.connections.{$connection}.database"),
                ];

                $password = Config::get("database.connections.{$connection}.password");
                if ($password) {
                    $args[] = '--password='.$password;
                }

                $result = Process::run($args);

                if (! $result->successful()) {
                    throw new \RuntimeException($result->errorOutput() ?: 'mysqldump failed');
                }

                File::put($destination, $result->output());
            }

            $size = File::size($destination);

            $backup->update([
                'filename' => $filename,
                'size_bytes' => $size,
                'status' => 'completed',
            ]);

            $this->info("Backup completed: {$filename} ({$size} bytes)");

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $backup->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $this->error('Backup failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
