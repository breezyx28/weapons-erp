<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: dejavusans, sans-serif; font-size: 11px; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #eee; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>تقرير المبيعات</h1>
    <p>عدد الفواتير: {{ $summary['count'] }} — الإيرادات: {{ $summary['revenue'] }} {{ \App\Support\Currency::SUFFIX }}</p>
    <table>
        <thead>
            <tr>
                <th>رقم الفاتورة</th><th>التاريخ</th><th>العميل</th><th>الأسلحة</th><th>الإجمالي</th><th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                <td>{{ $row['invoice_number'] }}</td>
                <td>{{ $row['invoice_date'] }}</td>
                <td>{{ $row['recipient_name'] }}</td>
                <td>{{ $row['lines_count'] }}</td>
                <td>{{ $row['total'] }}</td>
                <td>{{ $row['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
