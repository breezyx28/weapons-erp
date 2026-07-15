<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 24px; }
        body {
            font-family: dejavusans, sans-serif;
            font-size: 12px;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 { margin: 0 0 4px; font-size: 22px; }
        .header .shop-meta { font-size: 11px; color: #444; line-height: 1.6; }
        .header .logo { max-height: 60px; margin-bottom: 8px; }
        .meta { margin-bottom: 20px; }
        .meta table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 4px 8px; vertical-align: top; }
        .items { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .items th, .items td { border: 1px solid #ccc; padding: 8px; text-align: right; }
        .items th { background: #f0f0f0; }
        .totals { margin-top: 16px; width: 100%; border-collapse: collapse; }
        .totals td { padding: 4px 8px; }
        .totals .label { text-align: right; font-weight: bold; width: 80%; }
        .totals .value { text-align: left; width: 20%; white-space: nowrap; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        @if($shop->logo_path)
            <img class="logo" src="{{ public_path('storage/'.$shop->logo_path) }}" alt="logo">
        @endif
        <h1>{{ $shop->shop_name }}</h1>
        <div class="shop-meta">
            @if($shop->address)<div>{{ $shop->address }}</div>@endif
            @if($shop->phone)<div>هاتف: {{ $shop->phone }}</div>@endif
            @if($shop->license_number)<div>رقم الترخيص: {{ $shop->license_number }}</div>@endif
        </div>
        <p style="margin-top: 12px; font-size: 16px; font-weight: bold;">فاتورة {{ $invoice->typeLabel() }} — {{ $invoice->invoice_number }}</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>التاريخ:</strong> {{ $invoice->invoice_date->format('Y-m-d') }}</td>
                <td><strong>الحالة:</strong> {{ $invoice->statusLabel() }}</td>
            </tr>
            @if($invoice->paymentMethodLabel())
            <tr>
                <td colspan="2"><strong>طريقة الدفع:</strong> {{ $invoice->paymentMethodLabel() }}</td>
            </tr>
            @endif
            <tr>
                <td colspan="2"><strong>المستلم:</strong> {{ $invoice->recipient_name }}</td>
            </tr>
            @if($invoice->recipient_phone)
            <tr><td colspan="2"><strong>الهاتف:</strong> {{ $invoice->recipient_phone }}</td></tr>
            @endif
            @if($invoice->recipient_national_id)
            <tr><td colspan="2"><strong>رقم الهوية:</strong> {{ $invoice->recipient_national_id }}</td></tr>
            @endif
            @if($invoice->recipient_address)
            <tr><td colspan="2"><strong>العنوان:</strong> {{ $invoice->recipient_address }}</td></tr>
            @endif
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>رقم السلاح</th>
                <th>الوصف</th>
                <th>الكمية</th>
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
                <td>{{ \App\Support\Currency::format($line->unit_price) }}</td>
                <td>{{ \App\Support\Currency::format($line->line_total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="label">المجموع الفرعي:</td>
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
    <p><strong>ملاحظات:</strong> {{ $invoice->notes }}</p>
    @endif

    <div class="footer">
        تم إنشاء هذه الفاتورة بواسطة {{ $shop->shop_name }} — {{ now()->format('Y-m-d H:i') }}
    </div>
</body>
</html>
