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
    <h1>تقرير المنصرفات</h1>
    <p>عدد السجلات: {{ $summary['count'] }} — الإجمالي: {{ $summary['total'] }} {{ \App\Support\Currency::SUFFIX }}</p>
    <table>
        <thead>
            <tr>
                <th>التاريخ</th><th>العنوان</th><th>التصنيف</th><th>طريقة الدفع</th><th>المبلغ</th><th>أضافه</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                <td>{{ $row['expense_date'] }}</td>
                <td>{{ $row['title'] }}</td>
                <td>{{ $row['category'] }}</td>
                <td>{{ $row['payment_method'] }}</td>
                <td>{{ $row['amount'] }}</td>
                <td>{{ $row['created_by'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
