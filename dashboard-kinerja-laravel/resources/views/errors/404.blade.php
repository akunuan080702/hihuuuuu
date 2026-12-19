<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/img/favicon-infraswil.png') }}?v=20261207e">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=20261207e">
    <title>404 - Halaman Tidak Ditemukan | BAPPERIDA Kab. Jombang</title>
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}?v=20261209" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="dash-card text-center p-4" style="max-width: 480px; width: 100%; border-radius: 22px;">
        <div class="dash-card-body align-items-center">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                <button type="button" class="js-glow-logo logo-jombang rounded-3 p-1" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="width: 50px; height: 50px; background: rgba(37, 99, 235, 0.12); border: 1px solid var(--border-color); display: inline-flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Kab. Jombang" style="width: 100%; height: 100%; object-fit: contain;">
                </button>
                <button type="button" class="js-glow-logo logo-infraswil rounded-3 p-1" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); display: inline-flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Bidang INFRASWIL" style="width: 100%; height: 100%; object-fit: contain;">
                </button>
            </div>
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 mb-2">Kode 404 &bull; Halaman Tidak Ditemukan</span>
            <h1 class="h4 fw-bold mb-2">Halaman Tidak Ditemukan</h1>
            <p class="small text-muted mb-4">Alamat yang Anda buka tidak tersedia atau sudah dipindahkan ke menu lain.</p>
            <a href="{{ url('/') }}" class="btn-primary-luxury text-decoration-none">
                <i class="bi bi-house-door"></i><span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>
    <script src="{{ asset('assets/js/theme.js') }}?v=20261208"></script>
</body>
</html>
