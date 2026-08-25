<?php

namespace App\Services;

use App\Models\Website;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class DeploymentService
{
    public function deploy(Website $website): array
    {
        if (!$website->repository) {
            return ['success' => false, 'output' => 'No repository configured.'];
        }

        $rootPath = $website->root_path;
        $branch = $website->branch ?: 'main';
        $repoUrl = "https://github.com/{$website->repository}.git"; // Basic public repo for now
        $outputLog = "";

        try {
            // 1. Clone or Fetch
            if (!is_dir($rootPath . '/.git')) {
                // Ensure directory exists
                if (!is_dir($rootPath)) {
                    mkdir($rootPath, 0755, true);
                }
                
                $clone = Process::path(dirname($rootPath))->run(['git', 'clone', '-b', $branch, $repoUrl, basename($rootPath)]);
                $outputLog .= $clone->output() . "\n" . $clone->errorOutput();
                
                if (!$clone->successful()) {
                    return ['success' => false, 'output' => $outputLog];
                }
            } else {
                $fetch = Process::path($rootPath)->run(['git', 'fetch', 'origin']);
                $outputLog .= $fetch->output() . "\n" . $fetch->errorOutput();
                
                $checkout = Process::path($rootPath)->run(['git', 'checkout', $branch]);
                $outputLog .= $checkout->output() . "\n" . $checkout->errorOutput();
                
                $pull = Process::path($rootPath)->run(['git', 'pull', 'origin', $branch]);
                $outputLog .= $pull->output() . "\n" . $pull->errorOutput();
                
                if (!$pull->successful()) {
                    return ['success' => false, 'output' => $outputLog];
                }
            }

            // 2. Composer Install
            if (file_exists($rootPath . '/composer.json')) {
                $composer = Process::path($rootPath)->run(['composer', 'install', '--no-interaction', '--prefer-dist', '--optimize-autoloader']);
                $outputLog .= $composer->output() . "\n" . $composer->errorOutput();
            }

            // 3. NPM Build
            if (file_exists($rootPath . '/package.json')) {
                $npmInstall = Process::path($rootPath)->run(['npm', 'install']);
                $outputLog .= $npmInstall->output() . "\n" . $npmInstall->errorOutput();
                
                $npmBuild = Process::path($rootPath)->run(['npm', 'run', 'build']);
                $outputLog .= $npmBuild->output() . "\n" . $npmBuild->errorOutput();
            }

            // 4. Laravel Optimization
            if (file_exists($rootPath . '/artisan')) {
                $migrate = Process::path($rootPath)->run(['php', 'artisan', 'migrate', '--force']);
                $outputLog .= $migrate->output() . "\n" . $migrate->errorOutput();

                $optimize = Process::path($rootPath)->run(['php', 'artisan', 'optimize:clear']);
                $outputLog .= $optimize->output() . "\n" . $optimize->errorOutput();
            }

            return ['success' => true, 'output' => $outputLog];

        } catch (\Exception $e) {
            Log::error("Deployment failed for {$website->domain}: " . $e->getMessage());
            return ['success' => false, 'output' => $outputLog . "\nException: " . $e->getMessage()];
        }
    }
}
