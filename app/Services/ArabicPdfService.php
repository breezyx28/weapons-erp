<?php

namespace App\Services;

use Illuminate\Http\Response as HttpResponse;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class ArabicPdfService
{
    public function download(string $view, array $data, string $filename, bool $landscape = false): HttpResponse
    {
        $pdf = $this->render($view, $data, $landscape);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function stream(string $view, array $data, string $filename, bool $landscape = false): HttpResponse
    {
        $pdf = $this->render($view, $data, $landscape);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    private function render(string $view, array $data, bool $landscape): string
    {
        $tempDir = storage_path('framework/mpdf');

        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => $landscape ? 'A4-L' : 'A4',
            'tempDir' => $tempDir,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'autoArabic' => true,
            'default_font' => 'dejavusans',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML(view($view, $data)->render());

        return $mpdf->Output('', Destination::STRING_RETURN);
    }
}
