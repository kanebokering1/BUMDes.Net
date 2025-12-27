<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - WiFi Business Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <!-- Logo / Title -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">WiFi Manager</h2>
                            <p class="text-muted">Silakan login untuk melanjutkan</p>
                        </div>

                        <!-- Login Form -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input 
                                    type="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    autofocus
                                    placeholder="nama@email.com"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input 
                                    type="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    id="password" 
                                    name="password" 
                                    required
                                    placeholder="Masukkan password"
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-3 form-check">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input" 
                                    id="remember" 
                                    name="remember"
                                >
                                <label class="form-check-label" for="remember">
                                    Ingat Saya
                                </label>
                            </div>

                            <!-- Login Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Login
                                </button>
                            </div>
                        </form>

                        <!-- Back to Home -->
                        <div class="text-center mt-4">
                            <a href="{{ url('/') }}" class="text-muted text-decoration-none">
                                <small>← Kembali ke Beranda</small>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Demo Credentials (Remove in production) -->
                <div class="card mt-3 bg-warning bg-opacity-10 border-warning">
                    <div class="card-body py-2">
                        <small class="text-muted">
                            <strong>Demo:</strong> Buat user dengan <code>php artisan tinker</code> 
                            <br>lalu: <code>User::factory()->create(['email' => 'admin@test.com'])</code>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
