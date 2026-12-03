<x-layouts.app title="Login">
    <h1>Login</h1>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</x-layouts.app>