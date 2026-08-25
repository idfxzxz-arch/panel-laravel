<?php

namespace App\Services;

use App\Models\Website;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class BackupService
{
    protected string $storagePath = '/var/www/hostpanel/storage/backups';

    public function createWebsiteBackup(Website $website): array
    {
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }

        $filename = $website->domain . '_backup_' . date('Y-m-d_H-i-s') . '.tar.gz';
        $fullPath = $this->storagePath . '/' . $filename;
        $targetDir = $website->root_path;

        if (!is_dir($targetDir)) {
            return ['success' => false, 'error' => 'Website root directory does not exist.'];
        }

        // Use safe array execution for tar
        $process = Process::timeout(300)->run([
            'tar',
            '-czf',
            $fullPath,
            '-C', dirname($targetDir),
            basename($targetDir)
        ]);

        if (!$process->successful()) {
            Log::error("Website backup failed for {$website->domain}: " . $process->errorOutput());
            return ['success' => false, 'error' => $process->errorOutput()];
        }

        return [
            'success' => true, 
            'path' => $fullPath,
            'size' => filesize($fullPath)
        ];
    }
}
