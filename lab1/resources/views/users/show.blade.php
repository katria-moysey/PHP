<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Перегляд користувача</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h2>Деталі користувача</h2>

    <ul>
        <li><strong>Ім'я:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Дата реєстрації:</strong> {{ $user->created_at }}</li>
    </ul>

    <a href="{{ route('users.index') }}">Повернутися до списку</a>

</body>
</html>