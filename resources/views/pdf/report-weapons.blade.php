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
    <h1>تقرير الأسلحة</h1>
    <table>
        <thead>
            <tr>
                <th>رقم السلاح</th><th>النوع</th><th>الصانع</th><th>الموديل</th><th>الحالة</th><th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weapons as $row)
            <tr>
                @foreach((array)$row as $cell)
                <td>{{ is_array($cell) ? ($cell['serial_number'] ?? json_encode($cell)) : $cell }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
