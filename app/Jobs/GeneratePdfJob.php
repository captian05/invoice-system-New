<?php

namespace App\Jobs;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Storage;
use PDF;

use App\Jobs\SendEmailJob;

class GeneratePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $invoiceId;

    public function __construct($invoiceId)
    {
        $this->invoiceId = $invoiceId;
    }

    public function handle(): void
    {
        $invoice = Invoice::find($this->invoiceId);

        if (!$invoice || $invoice->status !== 'pending') return;

        $data = json_decode($invoice->payload, true);
        $html = view('invoices.template', ['data' => $data])->render();

        $path = "invoices/{$invoice->invoice_number}.pdf";
        $fullPath = storage_path("app/public/{$path}");

        try {
            Browsershot::html($html)
                ->setNodeBinary('C:\Program Files\nodejs\node.exe') // 👈 adjust if Node path differs
                ->setNpmBinary('C:\Program Files\nodejs\npm.cmd')   // 👈 adjust if needed
                ->noSandbox()
                ->format('A4')
                ->save($fullPath);

            $invoice->update([
                'pdf_path' => "public/{$path}",
                'status' => 'pdf_generated',
            ]);

            SendEmailJob::dispatch($invoice->id);
        } catch (\Exception $e) {
            \Log::error("PDF generation failed for Invoice {$invoice->id}: " . $e->getMessage());

            // Optional fallback to DomPDF
            $this->fallbackToDomPDF($html, $fullPath, $invoice);
        }
    }

    protected function fallbackToDomPDF($html, $fullPath, $invoice)
    {
        try {
            $pdf = \PDF::loadHTML($html);
            $pdf->save($fullPath);

            $invoice->update([
                'pdf_path' => "public/invoices/{$invoice->invoice_number}.pdf",
                'status' => 'pdf_generated',
            ]);

            SendEmailJob::dispatch($invoice->id);
            \Log::info("Fallback PDF generated using DomPDF for Invoice {$invoice->id}");
        } catch (\Exception $ex) {
            \Log::error("Fallback PDF failed for Invoice {$invoice->id}: " . $ex->getMessage());
        }
    }

}
