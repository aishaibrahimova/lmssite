<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Maliyyə Hesabatı</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .income { color: green; font-weight: bold; }
        .expense { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Mənim Gəlir və Xərclərim</h2>
    <table class="w-full mt-4 border">
        <thead>
            <tr>
                <th class="p-2 border">Təsvir</th>
                <th class="p-2 border">Məbləğ</th>
                <th class="p-2 border">Növ</th>
                <th class="p-2 border">Tarix</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $transaction)
            <tr class="border-b text-black">
                <td class="p-2 border">{{ $transaction->title }}</td>
                <td class="p-2 border">{{ $transaction->amount }} AZN</td>
                <td class="{{ $transaction->type }}">
                    {{ $transaction->type == 'income' ? 'Gəlir' : 'Xərc' }}
                </td>
                <td class="p-2 border">{{ $transaction->created_at->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>