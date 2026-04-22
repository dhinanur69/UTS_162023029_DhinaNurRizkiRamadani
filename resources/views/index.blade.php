<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Sepatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">ANTAPANI GUDANG</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
            
                    @if(session()->has('user'))
                        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="hero text-center text-white d-flex align-items-center" style="background-color: #222; height: 250px;">
        <div class="container">
            <h1>Sistem Manajemen Gudang</h1>
            <p>Kelola Data Gudang Dengan Mudah</p>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-auto">
        &copy; 2026 Antapani Barang - Sistem Manajemen Gudang.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>