<?php

namespace App\Console\Commands;

use App\Jobs\CheckInactiveClientsJob;
use Illuminate\Console\Command;

class CheckInactiveClientsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clients:check-inactive
                            {--days=7 : Number of days without interaction to consider inactive}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for inactive clients and generate alerts';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');

        $this->info("Checking for clients inactive for {$days}+ days...");

        CheckInactiveClientsJob::dispatch($days);

        $this->info('Inactive client check queued successfully!');
        $this->newLine();
        $this->comment('Alerts will be generated for clients with no interactions.');

        return Command::SUCCESS;
    }
}
