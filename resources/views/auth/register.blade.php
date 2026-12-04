<x-layouts.app title="Register">
    <style>
        .auth-form { max-width: 420px; }
        .auth-form .field { margin-bottom: 1rem; }
        .auth-form label { display: block; margin-bottom: .25rem; font-weight: 600; }
        .auth-form input {
            width: 100%;
            padding: .5rem .6rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .auth-form .error { color: #dc2626; font-size: .875rem; margin: .25rem 0 0; }
    </style>

    <h1>Register</h1>

    <form method="POST" action="{{ route('register.submit') }}" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit" class="btn">Register</button>
    </form>
</x-layouts.app>