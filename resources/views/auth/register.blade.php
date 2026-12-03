<x-layouts.app title="Register">
    <h1>Register</h1>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        @error('password')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation">

        <button type="submit">Register</button>
    </form>
</x-layouts.app>