<?php

namespace App\Console\Commands;

use App\Models\EventMatch;
use Illuminate\Console\Command;
use Carbon\Carbon;

class FillMatchSalesDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'matches:fill-sales-dates 
                            {--days-before=30 : Number of days before match_date to start sales}
                            {--days-before-end=1 : Number of days before match_date to end sales}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill sales_start_date and sales_end_date for matches that have empty values';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $timezone = 'Asia/Jakarta';
        $daysBefore = (int) $this->option('days-before');
        $daysBeforeEnd = (int) $this->option('days-before-end');
        
        $this->info("Mengisi sales_start_date dan sales_end_date untuk matches...");
        $this->info("Sales akan dimulai {$daysBefore} hari sebelum match_date");
        $this->info("Sales akan berakhir {$daysBeforeEnd} hari sebelum match_date");
        $this->newLine();

        // Get all matches with null sales dates
        $matches = EventMatch::whereNull('sales_start_date')
            ->orWhereNull('sales_end_date')
            ->get();

        if ($matches->isEmpty()) {
            $this->info('Tidak ada matches yang perlu diisi.');
            return Command::SUCCESS;
        }

        $this->info("Ditemukan {$matches->count()} matches yang perlu diisi.");
        $this->newLine();

        $updated = 0;
        $today = Carbon::today($timezone);

        foreach ($matches as $match) {
            $matchDate = Carbon::parse($match->match_date, $timezone)->startOfDay();
            
            // Calculate sales_start_date: daysBefore days before match_date, but not before today
            $salesStartDate = $matchDate->copy()->subDays($daysBefore);
            if ($salesStartDate->lt($today)) {
                $salesStartDate = $today;
            }

            // Calculate sales_end_date: daysBeforeEnd days before match_date, but not before today
            $salesEndDate = $matchDate->copy()->subDays($daysBeforeEnd);
            if ($salesEndDate->lt($today)) {
                $salesEndDate = $today;
            }

            // Ensure sales_end_date is not before sales_start_date
            if ($salesEndDate->lt($salesStartDate)) {
                $salesEndDate = $salesStartDate->copy();
            }

            // Update match
            $match->sales_start_date = $salesStartDate->format('Y-m-d');
            $match->sales_end_date = $salesEndDate->format('Y-m-d');
            $match->save();

            $updated++;
            
            $this->line("✓ {$match->home_team} vs {$match->away_team}");
            $this->line("  Match Date: {$matchDate->format('H:i d-m-Y')} WIB");
            $this->line("  Sales Start: {$salesStartDate->format('H:i d-m-Y')} WIB");
            $this->line("  Sales End: {$salesEndDate->copy()->endOfDay()->format('H:i d-m-Y')} WIB");
            $this->newLine();
        }

        $this->info("Berhasil mengisi {$updated} matches!");
        
        return Command::SUCCESS;
    }
}
