<?php
namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CancelUnpaidOrders extends Command
{
    protected $signature   = 'orders:cancel-unpaid';
    protected $description = 'Cancel orders that are pending and have no paid payment after 24 hours';

    public function handle(): void
    {
        $cancelled = Order::where('status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->whereDoesntHave('payment', fn($q) => $q->where('status', 'paid'))
            ->update(['status' => 'cancelled']);

        $this->info("Cancelled {$cancelled} unpaid orders.");
    }
}