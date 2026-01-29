<?php

namespace App\Console\Commands;

use App\Jobs\CalculateDailyHealthScoresJob;
use Illuminate\Console\Command;

class CalculateHealthScoresCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'health:calculate 
                            {--tenant= : Calculate for specific tenant ID}
                            {--force : Force recalculation even if recently calculated}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate health scores for all active clients';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting health score calculation...');

        $tenantId = $this->option('tenant');
        $force = $this->option('force');

        // Dispatch the batch job
        CalculateDailyHealthScoresJob::dispatch($tenantId, $force);

        $message = $tenantId 
            ? "Health score calculation queued for tenant {$tenantId}"
            : 'Health score calculation queued for all tenants';

        $this->info($message);
        $this->newLine();
        $this->comment('💡 Tip: Monitor queue with: php artisan queue:work');

        return Command::SUCCESS;
    }
}
