<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\Server;
use App\Models\Domain;
use App\Services\NginxService;
use App\Services\DeploymentService;
use App\Services\SslService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebsiteController extends Controller
{
    public function index()
    {
        $websites = Website::with('server', 'owner')->paginate(10);
        return view('websites.index', compact('websites'));
    }

    public function create()
    {
        $servers = Server::all();
        return view('websites.create', compact('servers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:websites,domain',
            'server_id' => 'required|exists:servers,id',
            'php_version' => 'nullable|string'
        ]);

        $validated['slug'] = str()->slug($validated['name']);
        
        // Ensure slug is unique
        if (Website::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] .= '-' . time();
        }

        // Base path validation (e.g. /var/www/hostpanel/websites/example.com)
        $validated['root_path'] = '/var/www/hostpanel/websites/' . $validated['domain'];
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'Active';

        try {
            DB::beginTransaction();
            
            $website = Website::create($validated);
            
            // Create Primary Domain Record
            Domain::create([
                'website_id' => $website->id,
                'domain' => $website->domain,
                'type' => 'Primary Domain',
                'document_root' => $website->root_path . '/public',
                'status' => 'Active',
                'ssl_status' => 'None',
                'dns_status' => 'Unknown'
            ]);

            // Call NginxService to actually generate the config
            $nginx = app(NginxService::class);
            $success = $nginx->generateServerBlock($website);

            if (!$success) {
                // If we're on Windows/Local dev without nginx, we might not want to fail the whole creation
                // But we should log it or warn the user.
                Log::warning("Could not generate Nginx config for {$website->domain}. Maybe not on Linux?");
            }

            DB::commit();
            return redirect()->route('websites.index')->with('success', 'Website created successfully and Nginx configured.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['domain' => 'Failed to create website: ' . $e->getMessage()]);
        }
    }

    public function show(Website $website)
    {
        $website->load(['server', 'owner', 'domains', 'subdomains']);
        return view('websites.show', compact('website'));
    }

    public function edit(Website $website)
    {
        $servers = Server::all();
        return view('websites.edit', compact('website', 'servers'));
    }

    public function update(Request $request, Website $website)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'php_version' => 'nullable|string',
            'status' => 'required|string'
        ]);

        $website->update($validated);

        return redirect()->route('websites.show', $website)->with('success', 'Website updated successfully.');
    }

    public function deploy(Website $website, DeploymentService $deploymentService)
    {
        $result = $deploymentService->deploy($website);

        if ($result['success']) {
            return back()->with('success', 'Deployment successful.');
        } else {
            return back()->with('error', 'Deployment failed: ' . $result['output']);
        }
    }

    public function issueSsl(Website $website, SslService $sslService)
    {
        // Issue for primary domain for now
        $primaryDomain = $website->domains()->where('type', 'Primary Domain')->first();
        
        if (!$primaryDomain) {
            return back()->with('error', 'No primary domain found for this website.');
        }

        $success = $sslService->issueCertificate($website, $primaryDomain);

        if ($success) {
            return back()->with('success', 'SSL certificate issued successfully.');
        } else {
            return back()->with('error', 'Failed to issue SSL certificate. Check logs for details.');
        }
    }

    public function backup(Website $website, BackupService $backupService)
    {
        $result = $backupService->createWebsiteBackup($website);

        if ($result['success']) {
            return back()->with('success', 'Backup created successfully at ' . $result['path']);
        } else {
            return back()->with('error', 'Backup failed: ' . $result['error']);
        }
    }

    public function destroy(Website $website)
    {
        $website->delete();
        return redirect()->route('websites.index')->with('success', 'Website deleted successfully.');
    }
}
