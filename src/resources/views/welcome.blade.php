<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>授業の新規登録</title>
</head>
<body>
    <h1>授業の新規登録</h1>

    <p><a href="/entries">一覧へ戻る</a></p>

    <form action="/entries" method="POST">
        @csrf

        <div>
            <label for="day">曜日</label>
            <select id="day" name="day" required>
                @foreach ($dayLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('day') == $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="period">時限</label>
            <select id="period" name="period" required>
                @for ($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" @selected(old('period') == $i)>{{ $i }}限</option>
                @endfor
            </select>
        </div>

        <div>
            <label for="title">授業名</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div>
            <label for="room">教室（任意）</label>
            <input id="room" type="text" name="room" value="{{ old('room') }}">
        </div>

        <button type="submit">登録する</button>
    </form>
</body>
</html>