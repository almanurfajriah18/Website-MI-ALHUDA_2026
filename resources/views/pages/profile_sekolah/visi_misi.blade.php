<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Visi & Misi - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --bg: #f8fafc;
            --card: #ffffff;
            --accent: #16a34a;
        }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #27ae60;
        }

        .page-header {
            margin: 36px 0 18px;
        }

        .page-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: var(--muted);
        }

        .vm-card {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 18px 30px -24px rgba(15, 23, 42, 0.4);
            padding: 24px;
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .vm-title {
            font-weight: 700;
            font-size: 16px;
            color: #15803d;
            margin-bottom: 8px;
        }

        .vm-text {
            line-height: 1.7;
            color: var(--ink);
            white-space: pre-line;
        }

        .vm-list {
            margin: 0;
            padding-left: 18px;
            line-height: 1.7;
            color: var(--ink);
        }
    </style>
</head>
<body>
    
    <!-- PAKAI BLADE INCLUDE -->
    @include('partials.navbar')
    
    <div class="container page-header">
        <div class="row align-items-end">
            <div class="col-lg-7">
                <h1 class="page-title">Visi & Misi</h1>
                <p class="page-subtitle">
                    Arah dan tujuan utama MI AL-HUDA CITATAH dalam membina karakter dan prestasi siswa.
                </p>
            </div>
        </div>
    </div>

    <div class="container">
        @if ($visiMisi)
            @php
                $misiText = trim((string) $visiMisi->misi);
                $misiLines = array_values(array_filter(array_map('trim', preg_split('/\\r\\n|\\r|\\n/', $misiText))));
                $useList = count($misiLines) > 1;
            @endphp

            <div class="vm-card">
                <div>
                    <div class="vm-title">Visi</div>
                    <div class="vm-text">{{ $visiMisi->visi }}</div>
                </div>
                <div>
                    <div class="vm-title">Misi</div>
                    @if ($useList)
                        <ol class="vm-list">
                            @foreach ($misiLines as $line)
                                <li>{{ ltrim($line, '0123456789. ') }}</li>
                            @endforeach
                        </ol>
                    @else
                        <div class="vm-text">{{ $misiText }}</div>
                    @endif
                </div>
            </div>
        @else
            <div class="text-muted">Belum ada data Visi & Misi.</div>
        @endif
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.footer')

</body>
</html>






