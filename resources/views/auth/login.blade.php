<h1>Login</h1>

<form method="POST" action="/login">
    @csrf

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}" required>

    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Login</button>
</form>

<p>
    Don't have an account?
    <a href="/register">Register</a>
</p>

@if ($errors->any())
    <div>
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif