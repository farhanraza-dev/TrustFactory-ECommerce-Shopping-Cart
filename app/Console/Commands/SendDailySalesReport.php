<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\SendDailySalesReportJob;

class SendDailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:daily-sales';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily sales report to admin email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminEmail = config('mail.admin_email', 'admin@example.com');

        SendDailySalesReportJob::dispatch($adminEmail);

        $this->info("Daily sales report job dispatched to {$adminEmail}");
        return self::SUCCESS;
    }
}
