<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Product;
use App\Mail\OrdersImportedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ImportOrdersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $path,
        public $user
    ) {}

    public function handle()
    {
        $file = Storage::get($this->path);
        $lines = array_map('str_getcsv', explode("\n", trim($file)));

        array_shift($lines); // remove header

        foreach ($lines as $line) {
            if (count($line) < 3) continue;

            [$customer, $productId, $qty] = $line;

            $product = Product::find($productId);
            if (!$product) continue;

            Order::create([
                'customer_name' => $customer,
                'product_id' => $product->id,
                'quantity' => (int) $qty,
                'unit_price' => $product->price,
                'total' => $product->price * $qty,
            ]);
        }

        Mail::to($this->user->email)->send(new OrdersImportedMail());
    }
}
