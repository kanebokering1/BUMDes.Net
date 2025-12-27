<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>WiFi Business Manager</title>

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">WiFi Manager</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container my-5">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            <h1 class="card-title text-center mb-4">
                                <i class="bi bi-wifi"></i> Selamat Datang di WiFi Business Manager
                            </h1>
                            <p class="card-text text-center text-muted mb-4">
                                Kelola bisnis WiFi (mini provider) Anda dengan mudah
                            </p>

                            <div class="row mt-5">
                                <div class="col-md-4 mb-3">
                                    <div class="card text-center h-100 border-primary">
                                        <div class="card-body">
                                            <h2 class="display-4 text-primary">📝</h2>
                                            <h5 class="card-title">Login</h5>
                                            <p class="card-text">Akses sistem dengan aman</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="card text-center h-100 border-success">
                                        <div class="card-body">
                                            <h2 class="display-4 text-success">💳</h2>
                                            <h5 class="card-title">Transaksi</h5>
                                            <p class="card-text">Kelola data pelanggan & pembayaran</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="card text-center h-100 border-info">
                                        <div class="card-body">
                                            <h2 class="display-4 text-info">📊</h2>
                                            <h5 class="card-title">Report</h5>
                                            <p class="card-text">Laporan keuangan & statistik</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Mulai Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-light py-4 mt-5">
            <div class="container text-center">
                <p class="text-muted mb-0">WiFi Business Manager &copy; {{ date('Y') }}</p>
            </div>
        </footer>
    </body>
</html>
