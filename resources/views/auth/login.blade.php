<x-guest-layout>
    <h4 class="fw-bold mb-4 text-center">Sign in to your account</h4>

    @if($errors->any())
        <div class="alert alert-danger small">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success small">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="demo@quitbuddy.com"
                   required
                   autofocus>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label for="password" class="form-label fw-semibold">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-muted">Forgot password?</a>
                @endif
            </div>
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••"
                   required>
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            Sign In
        </button>

        @if (Route::has('register'))
            <p class="text-center text-muted small mb-0">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-primary fw-semibold">Create one</a>
            </p>
        @endif
    </form>

    <hr class="my-4">
    <div class="alert alert-light border small text-center mb-0">
        <strong>Demo account:</strong><br>
        demo@quitbuddy.com / password
    </div>
</x-guest-layout>
