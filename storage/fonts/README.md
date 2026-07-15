# Arabic PDF Fonts

This app uses **mPDF** (not DomPDF) for Arabic PDFs. mPDF handles RTL, bidirectional text, and Arabic letter shaping when these options are enabled in `App\Services\ArabicPdfService`:

- `autoScriptToLang`
- `autoLangToFont`
- `autoArabic`
- `SetDirectionality('rtl')`

## Default font

Reports and invoices use **DejaVu Sans** (`dejavusans`), bundled with mPDF. No extra font install is required for correct Arabic rendering.

## Optional: Cairo / Amiri

To use Cairo or Amiri instead, add `.ttf` files here and register them in `ArabicPdfService` via mPDF `fontDir` / `fontdata` with:

```php
'useOTL' => 0xFF,
'useKashida' => 75,
```

See [mPDF font configuration](https://mpdf.github.io/fonts-languages/fonts-in-mpdf-7-x.html).

## Temp files

mPDF writes cache files to `storage/framework/mpdf`. Ensure that directory is writable.

## Legacy DomPDF note

DomPDF does **not** support Arabic shaping (disconnected/reversed letters). Do not use it for Arabic content.
