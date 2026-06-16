@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">

```
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Create Account</h2>
                    <p class="text-muted">
                        Join the Todo List App today
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Full Name
                        </label>

                        <input id="name"
                               type="text"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input id="email"
                               type="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email"
                               required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <input id="password"
                               type="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               name="password"
                               placeholder="Create a password"
                               required>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <input id="password-confirm"
                               type="password"
                               class="form-control form-control-lg"
                               name="password_confirmation"
                               placeholder="Confirm your password"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-success btn-lg w-100">
                        Create Account
                    </button>

                    <div class="text-center mt-4">
                        <span class="text-muted">
                            Already have an account?
                        </span>

                        <a href="{{ route('login') }}"
                           class="text-decoration-none fw-bold">
                            Login
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
```

</div>
@endsection
