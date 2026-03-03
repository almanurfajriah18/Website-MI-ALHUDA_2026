{{-- resources/views/pages/profile_guru/data_guru.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Data Guru - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --bg: #f4f6f1;
            --ink: #1f2a20;
            --muted: #5f6b63;
            --accent: #4bb26a;
            --card: #ffffff;
            --shadow: 0 16px 36px rgba(31, 42, 32, 0.12);
            --radius: 18px;
        }
        body {
            font-family: "Sora", sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: var(--ink);
        }
        h1, h2, h3 {
            font-family: "Fraunces", serif;
        }
        .page-hero {
            padding: 28px 0 24px;
            text-align: center;
            margin-top: 14px;
        }
        .page-eyebrow {
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #2f6b4a;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .page-title {
            font-size: clamp(2rem, 4vw, 2.8rem);
        }
        .page-underline {
            width: 52px;
            height: 3px;
            background: #2f6b4a;
            border-radius: 999px;
            margin: 10px auto 0;
        }
        .page-subtitle {
            color: var(--muted);
            margin-left: auto;
            margin-right: auto;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .search-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid rgba(31, 42, 32, 0.12);
            border-radius: 999px;
            padding: 10px 16px;
            min-width: 240px;
            box-shadow: 0 8px 18px rgba(31, 42, 32, 0.06);
            color: var(--muted);
        }
        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 10px 16px;
            border: none;
            background: #eff8f1;
            color: #2a7b48;
            font-weight: 600;
        }
        .guru-grid {
            margin-bottom: 40px;
        }
        .guru-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid rgba(31, 42, 32, 0.18);
        }
        .guru-table th,
        .guru-table td {
            padding: 18px 22px;
            border-bottom: 1px solid rgba(76, 139, 90, 0.12);
            text-align: left;
            vertical-align: middle;
            font-size: 1rem;
        }
        .guru-table th {
            font-weight: 700;
            color: #f4fff7;
            background: #3a6a4e;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.9rem;
        }
        .guru-table tr:last-child td {
            border-bottom: none;
        }
        .guru-table tbody tr:nth-child(even) td {
            background: #f6fbf7;
        }
        .guru-photo {
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }
        .guru-photo img {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 3px solid #e8f3ec;
            display: block;
        }
        .guru-profile {
            display: flex;
            flex-direction: column;
        }
        .guru-name {
            font-weight: 700;
            color: var(--ink);
            font-size: 1.05rem;
        }
        .guru-email {
            font-size: 0.92rem;
            color: #7a8a80;
        }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(76, 139, 90, 0.2);
            background: #f0fbf3;
            color: #2a7b48;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .badge-status {
            background: #edf7f1;
            border-color: rgba(76, 139, 90, 0.2);
            color: #2a7b48;
            text-transform: none;
            letter-spacing: 0;
        }
        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #2a7b48;
        }
        .status-dot::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }
        .status-cut {
            color: #d4881d;
        }
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 1px solid rgba(31, 42, 32, 0.1);
            background: #ffffff;
            margin-bottom: 48px;
        }
        @media (max-width: 768px) {
            .guru-table th,
            .guru-table td {
                padding: 12px 14px;
                font-size: 0.9rem;
            }
        }
        .empty-state {
            background: var(--card);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        .footer-tight .footer-green {
            margin-top: 28px;
        }
    </style>
</head>
<body class="footer-tight">
    @include('partials.navbar')

    <main class="container">
        <section class="page-hero">
            <div class="page-eyebrow">Profil Guru</div>
            <h1 class="page-title">Data Guru</h1>
            <div class="page-underline"></div>
            <p class="page-subtitle mt-3">
                Informasi lengkap tenaga pendidik profesional MI AL-HUDA Citatah.
            </p>
        </section>

        @if ($dataGurus->isEmpty())
            <div class="empty-state">
                <h3 class="mb-2">Belum ada data guru</h3>
                <p class="mb-0">Silakan tambahkan data guru melalui panel admin.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="guru-table">
                    <thead>
                        <tr>
                            <th>Profil</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataGurus as $index => $guru)
                            @php
                                $foto = $guru->foto;
                                $photoUrl = null;
                                if ($foto) {
                                    if (\Illuminate\Support\Str::startsWith($foto, ['http://', 'https://', 'data:image'])) {
                                        $photoUrl = $foto;
                                    } elseif (\Illuminate\Support\Str::startsWith($foto, '/storage/')) {
                                        $photoUrl = asset(ltrim($foto, '/'));
                                    } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($foto)) {
                                        $photoUrl = \Illuminate\Support\Facades\Storage::url($foto);
                                    } else {
                                        $photoUrl = asset('storage/' . ltrim($foto, '/'));
                                    }
                                }
                                $statusLabel = $guru->status ?? '-';
                            @endphp
                            @php
                                $statusClass = $statusLabel === 'cuti' ? 'status-cut' : '';
                            @endphp
                            <tr>
                                <td>
                                    <span class="guru-photo">
                                        @if ($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="{{ $guru->nama }}">
                                        @else
                                            <img src="{{ asset('img/logosaja.png') }}" alt="Foto Guru">
                                        @endif
                                        <span class="guru-profile">
                                            <span class="guru-name">{{ $guru->nama }}</span>
                                            <span class="guru-email">{{ $guru->email ?? '-' }}</span>
                                        </span>
                                    </span>
                                </td>
                                <td>{{ $guru->nip ?: '-' }}</td>
                                <td><span class="badge-pill">{{ $guru->jabatan }}</span></td>
                                <td>
                                    <span class="status-dot {{ $statusClass }}">
                                        {{ ucfirst($statusLabel) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
