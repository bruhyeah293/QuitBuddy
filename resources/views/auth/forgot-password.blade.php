<x-guest-layout>
    <h4 class="fw-bold mb-2 text-center">Reset Password</h4>
    <p class="text-muted small text-center mb-4">Enter your email and we'll send you a reset link.</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-3">Send Reset Link</button>
        <p class="text-center text-muted small">
            <a href="{{ route('login') }}" class="text-primary">Back to login</a>
        </p>
    </form>
</x-guest-layout>
