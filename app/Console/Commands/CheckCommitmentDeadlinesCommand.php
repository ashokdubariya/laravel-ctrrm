<?php

namespace App\Console\Commands;

use App\Jobs\CheckOverdueCommitmentsJob;
use App\Jobs\CheckUpcomingCommitmentsJob;
use Illuminate\Console\Command;

class CheckCommitmentDeadlinesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'commitments:check-deadlines
                            {--type=all : Check type: overdue, upcoming, or all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check commitment deadlines and generate alerts';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $type = $this->option('type');

        $this->info('Checking commitment deadlines...');

        if (in_array($type, ['overdue', 'all'])) {
            CheckOverdueCommitmentsJob::dispatch();
            $this->line('Queued overdue commitments check');
        }

        if (in_array($type, ['upcoming', 'all'])) {
            CheckUpcomingCommitmentsJob::dispatch();
            $this->line('Queued upcoming commitments check');
        }

        $this->newLine();
        $this->info('Commitment deadline checks queued successfully!');

        return Command::SUCCESS;
    }
}
