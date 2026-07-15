<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\ShopSetting;
use Illuminate\Http\Response as HttpResponse;

class InvoicePdfService
{
    public function __construct(private ArabicPdfService $pdfService) {}

    public function generate(Invoice $invoice): HttpResponse
    {
        $invoice->load(['lines.weapon.weaponType', 'creator']);
        $shop = ShopSetting::current();

        $template = in_array($invoice->pdf_template, array_keys(Invoice::PDF_TEMPLATES), true)
            ? $invoice->pdf_template
            : 'classic';

        return $this->pdfService->stream(
            "pdf.invoice-{$template}",
            [
                'invoice' => $invoice,
                'shop' => $shop,
            ],
            "invoice-{$invoice->invoice_number}.pdf",
        );
    }
}
