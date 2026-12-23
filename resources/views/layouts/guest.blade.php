<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SIPADU</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body class="bg-primary bg-gradient min-vh-100 d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-@yield('lebar', '5')">
                <div class="text-center text-white mb-4">
                    <i class="bi bi-building display-4"></i>
                    <h3 class="fw-bold mt-2 mb-0">SIPADU</h3>
                    <p class="mb-0">Sistem Informasi Pelayanan Administrasi Terpadu</p>
                </div>
                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @yield('content')
                <p class="text-center mt-3 mb-0">
                    <a href="{{ url('/') }}" class="text-white">
                        <i class="bi bi-arrow-left"></i> Kembali ke beranda
                    </a>
                </p>
            </div>
        </div>
    </div>
    <script>
        // Tombol mata untuk melihat/menyembunyikan password
        function lihatPassword(idInput, idIkon) {
            const input = document.getElementById(idInput);
            const ikon = document.getElementById(idIkon);
            if (input.type === 'password') {
                input.type = 'text';
                ikon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                ikon.className = 'bi bi-eye';
            }
        }
    </script>
</body>

</html>