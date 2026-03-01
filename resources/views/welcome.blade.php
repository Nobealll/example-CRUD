<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PKKM - Stock Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>

<body>

    <div class="welcome-card">
        <div class="brand-icon">🛒</div>

        <div class="brand-label">Stock Management</div>
        <h1>Selamat Datang</h1>
        <p class="desc">Kelola data produk, pantau stok, dan lakukan operasi CRUD langsung dari panel admin.</p>

        <a href="{{ url('/products') }}" class="btn-go">
            <i class="bi bi-box-seam"></i>
            Buka Halaman Produk
            <i class="bi bi-arrow-right ms-auto"></i>
        </a>

        <hr class="divider">

        <div class="meta-row">
            <div class="meta-item">
                <i class="bi bi-check-circle-fill"></i> Laravel 10
            </div>
            <div class="meta-item">
                <i class="bi bi-check-circle-fill"></i> REST API
            </div>
            <div class="meta-item">
                <i class="bi bi-check-circle-fill"></i> Bootstrap 5
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
