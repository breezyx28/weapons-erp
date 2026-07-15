<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; direction: rtl; text-align: right; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 22px; }
        .meta { margin-bottom: 20px; }
        .meta table { width: 100%; }
        .meta td { padding: 4px 8px; vertical-align: top; }
        .items { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .items th, .items td { border: 1px solid #ccc; padding: 8px; }
        .items th { background: #f0f0f0; }
        .totals { margin-top: 16px; width: 100%; }
        .totals td { padding: 4px 8px; }
        .totals .label { text-align: left; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>الفريد — فاتورة {{ $invoice->typeLabel() }}</h1>
        <p>{{ $invoice->invoice_number }}</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>التاريخ:</strong> {{ $invoice->invoice_date->format('Y-m-d') }}</td>
                <td><strong>الحالة:</strong> {{ $invoice->statusLabel() }}</td>
            </tr>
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
            <td>{{ \App\Support\Currency::format($invoice->subtotal) }}</td>
        </tr>
        <tr>
            <td class="label">الضريبة:</td>
            <td>{{ \App\Support\Currency::format($invoice->tax) }}</td>
        </tr>
        <tr>
            <td class="label">الإجمالي:</td>
            <td><strong>{{ \App\Support\Currency::format($invoice->total) }}</strong></td>
        </tr>
    </table>

    @if($invoice->notes)
    <p><strong>ملاحظات:</strong> {{ $invoice->notes }}</p>
    @endif

    <div class="footer">
        تم إنشاء هذه الفاتورة بواسطة نظام الفريد — {{ now()->format('Y-m-d H:i') }}
    </div>
</body>
</html>
