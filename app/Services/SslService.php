<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\Website;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class SslService
{
    protected NginxService $nginxService;

    public function __construct(NginxService $nginxService)
    {
        $this->nginxService = $nginxService;
    }

    public function issueCertificate(Website $website, Domain $domain): bool
    {
        $domainName = $domain->domain;
        
        // Execute Certbot in non-interactive mode using webroot plugin
        $process = Process::timeout(120)->run([
            'certbot', 
            'certonly', 
            '--webroot', 
            '-w', $website->root_path . '/public', 
            '-d', $domainName, 
            '-d', 'www.' . $domainName,
            '--non-interactive', 
            '--agree-tos',
            '--email', $website->owner->email
        ]);

        if (!$process->successful()) {
            Log::error("Certbot issue failed for {$domainName}: " . $process->errorOutput());
            $domain->update(['ssl_status' => 'Error']);
            return false;
        }

        $domain->update(['ssl_status' => 'Valid']);
        $website->update(['ssl_enabled' => true]);

        // We would also update the Nginx configuration to include SSL directives here
        // and reload Nginx
        return $this->nginxService->testAndReload();
    }
}
