@extends('login.master.master_login_admin')
@section('content')
        <!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
@if ($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif
<form method="POST" action="/login_admin">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit">Login</button>
    </form>

</body>
</html>
@endsection