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
    <h1>تقرير التصاديق</h1>
    <table>
        <thead>
            <tr>
                <th>رقم التصديق</th><th>السلاح</th><th>البداية</th><th>الانتهاء</th><th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                <td>{{ $row['certificate_number'] }}</td>
                <td>{{ $row['weapon_serial'] }}</td>
                <td>{{ $row['issued_at'] }}</td>
                <td>{{ $row['expires_at'] }}</td>
                <td>{{ $row['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
