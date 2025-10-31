<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Jobs\GeneratePdfJob;

class GenerateInvoices extends Command
{
    protected $signature = 'invoices:generate';
    protected $description = 'Generate and send invoices for all users';

    public function handle(): void
    {
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'user_id' => $user->id,
                'payload' => json_encode([
                    'invoice_number' => 'INV-' . strtoupper(uniqid()),
                    'date' => now()->toDateString(),
                    'items' => [
                        ['name' => 'Service A', 'qty' => 1, 'price' => 100],
                        ['name' => 'Service B', 'qty' => 2, 'price' => 200],
                    ],
                ]),
                'idempotency_key' => uniqid('key_', true),
            ]);

            GeneratePdfJob::dispatch($invoice->id);
        }

        $this->info('Invoices queued successfully!');
    }
}
