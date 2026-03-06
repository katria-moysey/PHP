<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати користувача</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h2>Редагувати користувача: {{ $user->name }}</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT') <div style="margin-bottom: 10px;">
            <label>Ім'я:</label><br>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Новий пароль (залиште порожнім, якщо не хочете змінювати):</label><br>
            <input type="password" name="password">
        </div>

        <button type="submit" style="padding: 10px 15px; background-color: #ff9800; color: white; border: none; cursor: pointer;">Оновити дані</button>
        <a href="{{ route('users.index') }}" style="margin-left: 10px;">Скасувати</a>
    </form>

</body>
</html>