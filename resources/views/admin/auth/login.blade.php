<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
</head>
<body>
    <main style="max-width: 420px; margin: 48px auto; font-family: sans-serif;">
        <h1>Admin Login</h1>

        @if ($errors->any())
            <div style="color: #b91c1c;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus style="display: block; width: 100%;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required style="display: block; width: 100%;">
            </div>

            <label style="display: block; margin-bottom: 16px;">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
