<?php

namespace App\Jobs;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $invoiceId;

    public function __construct($invoiceId)
    {
        $this->invoiceId = $invoiceId;
    }

    public function handle(): void
    {
        $invoice = Invoice::with('user')->find($this->invoiceId);

        if (!$invoice || $invoice->status === 'email_sent') return;

        $pdf = storage_path('app/' . $invoice->pdf_path);

        Mail::send('emails.invoice', ['invoice' => $invoice], function ($message) use ($invoice, $pdf) {
            $message->to($invoice->user->email)
                    ->subject("Invoice #{$invoice->invoice_number}")
                    ->attach($pdf);
        });

        $invoice->update(['status' => 'email_sent']);
    }
}
