<?php

namespace App\Console\Commands;

use App\Models\Visit;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanOldVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'visits:clean {--days=90 : Number of days to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old visit records to maintain database performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);

        $this->info("Cleaning visit records older than {$days} days (before {$date->format('Y-m-d')})...");

        $count = Visit::where('visited_at', '<', $date)->delete();

        $this->info("✓ Deleted {$count} visit records.");
        
        return 0;
    }
}
