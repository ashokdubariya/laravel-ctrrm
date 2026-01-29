<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Models\TenantSetting;
use App\Notifications\DailyDigestNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendDailyDigestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'digest:send
                            {--tenant= : Send digest for specific tenant ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily digest emails to users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Preparing daily digest emails...');

        $tenantId = $this->option('tenant');
        
        // Get tenants to process
        $tenants = $tenantId 
            ? Tenant::where('id', $tenantId)->get()
            : Tenant::where('status', 'active')->get();

        if ($tenants->isEmpty()) {
            $this->warn('No active tenants found.');
            return Command::FAILURE;
        }

        $totalSent = 0;

        foreach ($tenants as $tenant) {
            // Check if daily digest is enabled for this tenant
            $digestEnabled = TenantSetting::where('tenant_id', $tenant->id)
                ->where('key', 'daily_digest')
                ->where('value', 'true')
                ->exists();
                
            if (!$digestEnabled) {
                $this->line("Skipping tenant {$tenant->name} - Daily digest disabled");
                continue;
            }

            // Get active users for this tenant
            $users = User::where('tenant_id', $tenant->id)
                ->where('status', 'active')
                ->get();

            foreach ($users as $user) {
                try {
                    $user->notify(new DailyDigestNotification());
                    $totalSent++;
                } catch (\Exception $e) {
                    $this->error("Failed to send digest to {$user->email}: {$e->getMessage()}");
                }
            }

            $this->line("Sent {$users->count()} digests for tenant: {$tenant->name}");
        }

        $this->newLine();
        $this->info("Daily digest sent to {$totalSent} users across {$tenants->count()} tenant(s)!");

        return Command::SUCCESS;
    }
}
