<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список користувачів</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h2>Список користувачів</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('users.create') }}" style="display: inline-block; margin-bottom: 15px; padding: 10px; background-color: #4CAF50; color: white; text-decoration: none;">+ Додати користувача</a>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left;">
        <thead>
            <tr>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('users.show', $user->id) }}">Переглянути</a> | 
                        <a href="{{ route('users.edit', $user->id) }}">Редагувати</a> | 
                        
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Ви впевнені?');">
                                @csrf
                                @method('DELETE') <button type="submit">Видалити</button>
                            </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
