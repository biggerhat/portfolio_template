<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login</title><meta name="robots" content="noindex">
    @vite('resources/css/admin.css')
</head>
<body>
<form class="panel login" method="post" action="{{ route('admin.login') }}">
    @csrf
    <h1>Admin login</h1>
    @if (! \App\Models\User::exists())<p class="warn">No admin account yet. Run <code>php artisan portfolio:admin</code> in the project folder.</p>@endif
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
    <label>Password <input type="password" name="password" required></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <button class="btn">Log in</button>
</form>
</body>
</html>
