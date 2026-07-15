<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 16px; }
        body {
            font-family: dejavusans, sans-serif;
            font-size: 10px;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 12px;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
        }
        .header-left, .header-right { display: table-cell; vertical-align: top; }
        .header-left { width: 70%; }
        .header-right { width: 30%; text-align: left; }
        .header h1 { margin: 0; font-size: 16px; }
        .header .meta-line { font-size: 9px; color: #444; line-height: 1.4; }
        .header .logo { max-height: 40px; }
        .invoice-title { font-size: 12px; font-weight: bold; margin: 8px 0; }
        .meta { margin-bottom: 10px; font-size: 9px; }
        .meta table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 2px 4px; }
        .items { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .items th, .items td { border: 1px solid #ccc; padding: 4px; text-align: right; font-size: 9px; }
        .items th { background: #f5f5f5; }
        .totals { margin-top: 8px; width: 50%; margin-right: 0; margin-left: auto; border-collapse: collapse; }
        .totals td { padding: 2px 4px; font-size: 9px; }
        .totals .label { text-align: right; font-weight: bold; }
        .totals .value { text-align: left; white-space: nowrap; }
        .footer { margin-top: 16px; text-align: center; font-size: 8px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>{{ $shop->shop_name }}</h1>
            @if($shop->address)<div class="meta-line">{{ $shop->address }}</div>@endif
            @if($shop->phone)<div class="meta-line">هاتف: {{ $shop->phone }}</div>@endif
            @if($shop->license_number)<div class="meta-line">ترخيص: {{ $shop->license_number }}</div>@endif
        </div>
        <div class="header-right">
            @if($shop->logo_path)
                <img class="logo" src="{{ public_path('storage/'.$shop->logo_path) }}" alt="logo">
            @endif
        </div>
    </div>

    <div class="invoice-title">
        {{ $invoice->typeLabel() }} — {{ $invoice->invoice_number }}
        <span style="font-weight: normal;">| {{ $invoice->invoice_date->format('Y-m-d') }} | {{ $invoice->statusLabel() }}</span>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>المستلم:</strong> {{ $invoice->recipient_name }}</td>
                @if($invoice->recipient_phone)
                <td><strong>هاتف:</strong> {{ $invoice->recipient_phone }}</td>
                @endif
            </tr>
            @if($invoice->paymentMethodLabel())
            <tr><td colspan="2"><strong>الدفع:</strong> {{ $invoice->paymentMethodLabel() }}</td></tr>
            @endif
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>السلاح</th>
                <th>الوصف</th>
                <th>كم</th>
                <th>السعر</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->lines as $index => $line)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $line->weapon?->serial_number }}</td>
                <td>{{ $line->description ?? ($line->weapon?->weaponType?->name ?? '—') }}</td>
                <td>{{ $line->quantity }}</td>
                <td>{{ \App\Support\Currency::formatNumber($line->unit_price) }}</td>
                <td>{{ \App\Support\Currency::formatNumber($line->line_total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="label">المجموع:</td>
            <td class="value">{{ \App\Support\Currency::format($invoice->subtotal) }}</td>
        </tr>
        <tr>
            <td class="label">الضريبة:</td>
            <td class="value">{{ \App\Support\Currency::format($invoice->tax) }}</td>
        </tr>
        <tr>
            <td class="label">الإجمالي:</td>
            <td class="value"><strong>{{ \App\Support\Currency::format($invoice->total) }}</strong></td>
        </tr>
    </table>

    @if($invoice->notes)
    <p style="font-size: 9px;"><strong>ملاحظات:</strong> {{ $invoice->notes }}</p>
    @endif

    <div class="footer">{{ $shop->shop_name }} — {{ now()->format('Y-m-d H:i') }}</div>
</body>
</html>
