<?php
// routes/web.php

use App\Models\Ekstrakurikuler;
use App\Models\ProgramUnggulan;
use App\Models\Kontak;
use App\Models\SaranaPrasarana;
use App\Models\SejarahSekolah;
use App\Models\DataGuru;
use App\Models\VisiMisi;
use App\Models\SepatahKata;
use App\Models\Berita;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    $sepatahKata = SepatahKata::query()->latest('id')->first();
    $beritas = Berita::query()
        ->where('status', 'published')
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->limit(12)
        ->get();
    $ppdbSetting = \App\Models\PpdbSetting::query()->latest('id')->first();

    return view('pages.beranda', [
        'sepatahKata' => $sepatahKata,
        'beritas' => $beritas,
        'ppdbSetting' => $ppdbSetting,
    ]);
})->name('beranda');

// Flat pages - PERHATIKAN: Sekarang ada folder!
Route::get('/berita', function () {
    $beritas = Berita::query()
        ->where('status', 'published')
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->get();

    return view('pages.berita.index', [
        'beritas' => $beritas,
    ]);  // ❌ YANG LAMA: pages.berita
})->name('berita');                     // ✅ YANG BARU: pages.berita.index

Route::get('/berita/{slug}', function (string $slug) {
    $berita = Berita::query()
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('pages.berita.detail', [
        'berita' => $berita,
    ]);
})->name('berita.detail');

Route::get('/kontak', function () {
    $kontak = Kontak::query()->latest('id')->first();

    return view('pages.kontak.index', [
        'kontak' => $kontak,
    ]);  // pages.kontak.index
})->name('kontak');

Route::get('/ppdb', function () {
    $ppdbSetting = \App\Models\PpdbSetting::query()
        ->with('waves')
        ->latest('id')
        ->first();

    return view('pages.ppdb.index', [
        'ppdbSetting' => $ppdbSetting,
    ]);    // pages.ppdb.index
})->name('ppdb');

Route::get('/admin/dashboard-export', function () {
    $period = request()->string('period', 'month')->toString();
    $selectedYear = (int) request()->integer('year', now()->year);
    $start = \Illuminate\Support\Carbon::create($selectedYear, 1, 1)->startOfDay();
    $end = \Illuminate\Support\Carbon::create($selectedYear, 12, 31)->endOfDay();

    $rows = [];

    if ($period === 'year') {
        $rows[] = ['Tahun', 'Total Kunjungan'];
        for ($year = $selectedYear - 4; $year <= $selectedYear; $year++) {
            $rangeStart = \Illuminate\Support\Carbon::create($year, 1, 1)->startOfDay();
            $rangeEnd = \Illuminate\Support\Carbon::create($year, 12, 31)->endOfDay();
            $total = (int) \App\Models\WebsiteVisit::query()
                ->whereBetween('date', [$rangeStart, $rangeEnd])
                ->sum('count');
            $rows[] = [$year, $total];
        }
    } else {
        $rows[] = ['Bulan', 'Total Kunjungan'];
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthMap = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];
        $buckets = array_fill_keys($labels, 0);
        $visits = \App\Models\WebsiteVisit::query()
            ->whereBetween('date', [$start, $end])
            ->get(['date', 'count']);

        foreach ($visits as $visit) {
            $month = \Illuminate\Support\Carbon::parse($visit->date)->month;
            $label = $monthMap[$month] ?? null;
            if ($label) {
                $buckets[$label] += (int) $visit->count;
            }
        }

        foreach ($labels as $label) {
            $rows[] = [$label, $buckets[$label] ?? 0];
        }
    }

    $csv = collect($rows)
        ->map(fn (array $row) => implode(',', $row))
        ->implode("\n");

    $filename = "statistik-kunjungan-{$selectedYear}.csv";

    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
})->middleware(['web', 'auth'])->name('admin.dashboard.export');

// Profile Sekolah Group - TIDAK PERLU index.blade.php di sini
Route::prefix('profile-sekolah')->name('profile-sekolah.')->group(function () {
    Route::get('/', function () {
        $sejarah = SejarahSekolah::query()->latest('id')->first();
        $visiMisi = VisiMisi::query()->latest('id')->first();
        $saranaPrasarana = SaranaPrasarana::query()->orderBy('id')->get();
        $kontak = Kontak::query()->latest('id')->first();

        return view('pages.profile_sekolah.index', [
            'sejarah' => $sejarah,
            'visiMisi' => $visiMisi,
            'saranaPrasarana' => $saranaPrasarana,
            'kontak' => $kontak,
        ]);
    })->name('index');
    
    Route::get('/sejarah', function () {
        return redirect()->to(route('profile-sekolah.index') . '#sejarah');
    })->name('sejarah');

    Route::get('/sejarah-kami', function () {
        $sejarah = SejarahSekolah::query()->latest('id')->first();

        return view('pages.profile_sekolah.sejarah_kami', [
            'sejarah' => $sejarah,
        ]);
    })->name('sejarah-kami');
    
    Route::get('/visi-misi', function () {
        $visiMisi = VisiMisi::query()->latest('id')->first();

        return view('pages.profile_sekolah.visi_misi', [
            'visiMisi' => $visiMisi,
        ]);
    })->name('visi-misi');
    
    Route::get('/sarana-prasarana', function () {
        $saranaPrasarana = SaranaPrasarana::query()->orderBy('id')->get();

        return view('pages.profile_sekolah.sarana_prasarana', [
            'saranaPrasarana' => $saranaPrasarana,
        ]);
    })->name('sarana');

    Route::get('/sarana-prasarana/{saranaPrasarana}', function (SaranaPrasarana $saranaPrasarana) {
        return view('pages.profile_sekolah.sarana_prasarana_detail', [
            'saranaPrasarana' => $saranaPrasarana,
        ]);
    })->name('sarana-detail');
    
});

// Profile Guru Group - TIDAK PERLU index.blade.php di sini
Route::prefix('profile-guru')->name('profile-guru.')->group(function () {
    Route::get('/', function () {
        $dataGurus = DataGuru::query()
            ->orderBy('nama')
            ->get();

        return view('pages.profile_guru.data_guru', [
            'dataGurus' => $dataGurus,
        ]);
    })->name('index');
    
    Route::get('/sepatah-kata', function () {
        return view('pages.profile_guru.sepatahkata');
    })->name('sepatah-kata');
    
    Route::get('/data-guru', function () {
        $dataGurus = DataGuru::query()
            ->orderBy('nama')
            ->get();

        return view('pages.profile_guru.data_guru', [
            'dataGurus' => $dataGurus,
        ]);
    })->name('data-guru');
    
    Route::get('/data-pegawai', function () {
        return view('pages.profile_guru.data_pegawai');
    })->name('data-pegawai');
});

// Kegiatan Group - TIDAK PERLU index.blade.php di sini
Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', function () {
        return view('pages.kegiatan.ekstrakulikuler'); // langsung ke salah satu halaman
    })->name('index');
    
    Route::get('/ekstrakulikuler', function () {
        $ekstrakurikulers = Ekstrakurikuler::query()
            ->orderBy('name')
            ->get();

        return view('pages.kegiatan.ekstrakulikuler', [
            'ekstrakurikulers' => $ekstrakurikulers,
        ]);
    })->name('ekstrakulikuler');
    
    Route::get('/program-unggulan', function () {
        $programUnggulans = ProgramUnggulan::query()
            ->orderBy('name')
            ->get();

        return view('pages.kegiatan.program_unggulan', [
            'programUnggulans' => $programUnggulans,
        ]);
    })->name('program-unggulan');
});

// Login route
Route::get('/login', function () {
    return view('auth.login');
})->name('login');


