<?php

namespace App\Services;

use App\Models\Website;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class NginxService
{
    protected string $configPath = '/etc/nginx/sites-available';
    protected string $enabledPath = '/etc/nginx/sites-enabled';

    public function generateServerBlock(Website $website): bool
    {
        $domain = $website->domain;
        $root = $website->root_path . '/public';
        
        // Use PHP version configured on website or default to 8.2
        $phpVersion = $website->php_version ?: '8.2';
        $socket = "/run/php/php{$phpVersion}-fpm.sock";

        $config = <<<EOF
server {
    listen 80;
    server_name {$domain} www.{$domain};
    root {$root};

    index index.php index.html index.htm;
    
    # Security headers
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:{$socket};
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    error_log /var/log/nginx/{$domain}_error.log;
    access_log /var/log/nginx/{$domain}_access.log;
}
EOF;

        $confFile = "{$this->configPath}/{$domain}.conf";
        $symlink = "{$this->enabledPath}/{$domain}.conf";

        try {
            // Write config
            File::put($confFile, $config);
            
            // Create symlink if not exists
            if (!File::exists($symlink)) {
                // We use process array to avoid shell injection
                $process = Process::run(['ln', '-s', $confFile, $symlink]);
                if (!$process->successful()) {
                    Log::error("Failed to symlink nginx config for {$domain}: " . $process->errorOutput());
                    return false;
                }
            }

            return $this->testAndReload();
        } catch (\Exception $e) {
            Log::error("Exception in Nginx generateServerBlock: " . $e->getMessage());
            return false;
        }
    }

    public function testConfiguration(): bool
    {
        $process = Process::run(['nginx', '-t']);
        if (!$process->successful()) {
            Log::error("Nginx configuration test failed: " . $process->errorOutput());
            return false;
        }
        return true;
    }

    public function testAndReload(): bool
    {
        if ($this->testConfiguration()) {
            $process = Process::run(['systemctl', 'reload', 'nginx']);
            return $process->successful();
        }
        return false;
    }
    
    public function removeServerBlock(Website $website): bool
    {
        $domain = $website->domain;
        $confFile = "{$this->configPath}/{$domain}.conf";
        $symlink = "{$this->enabledPath}/{$domain}.conf";

        File::delete([$confFile, $symlink]);

        return $this->testAndReload();
    }
}
