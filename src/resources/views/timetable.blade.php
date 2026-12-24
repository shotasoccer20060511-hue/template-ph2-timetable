<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>履修一覧</title>
</head>
<body>
    <h1>登録済みの授業一覧</h1>

    <p><a href="/entries/create">新規登録する</a></p>

    @if ($entries->isEmpty())
        <p>まだ授業が登録されていません</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>曜日</th>
                    <th>時限</th>
                    <th>授業名</th>
                    <th>教室</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr>
                        <td>{{ $dayLabels[$entry->day] ?? $entry->day }}</td>
                        <td>{{ $entry->period }}限</td>
                        <td>{{ $entry->title }}</td>
                        <td>{{ $entry->room ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>