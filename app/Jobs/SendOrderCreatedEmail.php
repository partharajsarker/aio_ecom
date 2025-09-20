<?php

namespace App\Jobs;

use App\Mail\OrderCreated;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendOrderCreatedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Send email to customer
        Mail::to($this->order->user->email)->send(new OrderCreated($this->order));

        // Send email to vendors
        $vendors = $this->order->items->groupBy('vendor_id');

        foreach ($vendors as $vendorId => $items) {
            $vendor = $items->first()->vendor;
            Mail::to($vendor->user->email)->send(new \App\Mail\VendorOrderNotification($this->order, $items));
        }
    }
}
