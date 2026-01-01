<?php

namespace App\Jobs;

use App\Mail\DailySalesReportMail;
use App\Models\CartItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $adminEmail)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $date = now()->toDateString();

        // “Sold today” approximation: cart items touched today
        $items = CartItem::with('product')
            ->whereDate('updated_at', $date)
            ->get();

        $grouped = [];
        foreach ($items as $item) {
            if (!$item->product) continue;

            $pid = $item->product->id;
            if (!isset($grouped[$pid])) {
                $grouped[$pid] = [
                    'name' => $item->product->name,
                    'qty' => 0,
                    'unit_price' => (float) $item->product->price,
                    'total' => 0.0,
                ];
            }

            $grouped[$pid]['qty'] += (int) $item->quantity;
            $grouped[$pid]['total'] = $grouped[$pid]['qty'] * $grouped[$pid]['unit_price'];
        }

        $rows = array_values($grouped);
        $grandTotal = array_reduce($rows, fn($s, $r) => $s + $r['total'], 0.0);

        Mail::to($this->adminEmail)->send(
            new DailySalesReportMail($date, $rows, $grandTotal)
        );
    }
}
