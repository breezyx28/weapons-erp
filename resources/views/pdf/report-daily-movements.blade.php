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
    <h1>تقرير الحركة اليومية — {{ $date }}</h1>
    <table>
        <thead>
            <tr>
                <th>الوقت</th><th>السلاح</th><th>النوع</th><th>من</th><th>إلى</th><th>المستخدم</th><th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
            <tr>
                <td>{{ $row['time'] }}</td>
                <td>{{ $row['weapon_serial'] }}</td>
                <td>{{ $row['movement_type'] }}</td>
                <td>{{ $row['from_status'] }}</td>
                <td>{{ $row['to_status'] }}</td>
                <td>{{ $row['performer'] }}</td>
                <td>{{ $row['notes'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
