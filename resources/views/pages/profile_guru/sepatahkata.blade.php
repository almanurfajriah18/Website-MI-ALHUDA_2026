{{-- resources/views/pages/beranda.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>MI AL-HUDA CITATAH</title>
    <style>
        .footer-tight .footer-green {
            margin-top: 28px;
        }
    </style>
</head>
<body class="footer-tight">
    
    <!-- PAKAI BLADE INCLUDE -->
    @include('partials.navbar')
    
    <div class="container mt-3" style="margin-top: 28px !important;">
        <h1>HALAMAN sepatah kata</h1>
        <p>Selamat datang di MI AL-HUDA CITATAH</p>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.footer')

</body>
</html>





