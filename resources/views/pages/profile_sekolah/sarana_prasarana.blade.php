<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <title>Sarana &amp; Prasarana - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --green-700: #1c6b39;
            --green-600: #2b8a4a;
            --shadow-soft: 0 14px 30px rgba(16, 58, 34, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
        }

        h1, h2, h3 {
            font-family: 'Fraunces', serif;
        }

        .facility-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .facility-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
        }

        .facility-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

    </style>
</head>
<body>
    
    <!-- PAKAI BLADE INCLUDE -->
    @include('partials.navbar')
    
    <div class="container py-5">
        <div class="mb-4">
            <span class="badge rounded-pill text-success" style="background: rgba(43, 138, 74, 0.15);">Fasilitas</span>
            <h1 class="mt-3">Sarana &amp; Prasarana</h1>
            <p class="text-muted">Fasilitas utama yang mendukung pembelajaran dan kenyamanan siswa.</p>
        </div>
        <div class="facility-grid">
            @forelse ($saranaPrasarana as $item)
                <div class="facility-card">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/miAL-HUDA.png') }}" alt="{{ $item->name }}">
                    <div class="p-3">
                        <h5 class="mb-2">{{ $item->name }}</h5>
                        <p class="text-muted mb-0">
                            {{ \Illuminate\Support\Str::limit($item->short_description ?: $item->description, 120) }}
                        </p>
                        <a class="btn btn-sm btn-outline-success mt-3" href="{{ route('profile-sekolah.sarana-detail', $item) }}">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="facility-card">
                    <div class="p-3">
                        <h5 class="mb-2">Belum ada data</h5>
                        <p class="text-muted mb-0">Silakan isi dari admin Sarana &amp; Prasarana.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.footer')

</body>
</html>






