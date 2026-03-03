@php
    $user = auth()->user();
    $name = $user?->name ?? 'Admin';
    $year = now()->year;
    $period = $period ?? 'month';
    $compare = (bool) ($compare ?? false);
    $selectedYear = $selectedYear ?? $year;
    $availableYears = $availableYears ?? [$year];
    $periodStats = $periodStats ?? [];
    $compareStats = $compareStats ?? [];
    $yearOptions = $availableYears;

    $values = array_map(fn ($item) => (int) ($item['value'] ?? 0), $periodStats);
    $compareValues = array_map(fn ($item) => (int) ($item['value'] ?? 0), $compareStats);
    $maxValue = max(array_merge($values, $compareValues, [0]));
    $scaleMax = max(1000, (int) (ceil($maxValue / 1000) * 1000));
    $tickFractions = [1, 0.833, 0.666, 0.5, 0.333, 0.166, 0];

    $left = 60;
    $right = 830;
    $top = 20;
    $bottom = 240;
    $width = $right - $left;
    $height = $bottom - $top;
    $count = max(count($periodStats), 1);
    $stepX = $count > 1 ? $width / ($count - 1) : 0;

    $points = [];
    foreach ($periodStats as $index => $stat) {
        $x = $left + ($stepX * $index);
        $value = (int) ($stat['value'] ?? 0);
        $ratio = $scaleMax > 0 ? ($value / $scaleMax) : 0;
        $y = $bottom - ($ratio * $height);
        $points[] = [$x, $y];
    }

    $comparePoints = [];
    foreach ($compareStats as $index => $stat) {
        $x = $left + ($stepX * $index);
        $value = (int) ($stat['value'] ?? 0);
        $ratio = $scaleMax > 0 ? ($value / $scaleMax) : 0;
        $y = $bottom - ($ratio * $height);
        $comparePoints[] = [$x, $y];
    }

    $path = '';
    foreach ($points as $i => $point) {
        $path .= ($i === 0 ? 'M' : 'L') . number_format($point[0], 2, '.', '') . ',' . number_format($point[1], 2, '.', '');
    }

    $comparePath = '';
    foreach ($comparePoints as $i => $point) {
        $comparePath .= ($i === 0 ? 'M' : 'L') . number_format($point[0], 2, '.', '') . ',' . number_format($point[1], 2, '.', '');
    }

    $downloadQuery = request()->only(['period', 'year']);

    $ppdbSetting = $ppdbSetting ?? null;
    $ppdbOnlineOpen = $ppdbOnlineOpen ?? true;
    $ppdbOfflineOpen = $ppdbOfflineOpen ?? true;
    $ppdbAllClosed = $ppdbAllClosed ?? false;
    $ppdbEditUrl = $ppdbSetting
        ? route('filament.admin.resources.ppdb-settings.edit', ['record' => $ppdbSetting])
        : route('filament.admin.resources.ppdb-settings.create');
    $ppdbFormLink = $ppdbSetting?->google_form_link;
    $ppdbBrochure = $ppdbSetting?->brochure
        ? \Illuminate\Support\Facades\Storage::url($ppdbSetting->brochure)
        : null;

    $calendarDate = now();
    $calendarMonth = (int) $calendarDate->month;
    $calendarYear = (int) $calendarDate->year;
    $firstDay = \Illuminate\Support\Carbon::create($calendarYear, $calendarMonth, 1);
    $daysInMonth = $firstDay->daysInMonth;
    $startDow = (int) $firstDay->dayOfWeek; // 0 = Sun
    $monthNames = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
    $calendarLabel = strtoupper(($monthNames[$calendarMonth] ?? $calendarDate->format('F')) . ' ' . $calendarYear);
    $calendarCells = array_fill(0, $startDow, null);
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $calendarCells[] = $day;
    }
    $calendarCells = array_pad($calendarCells, ceil(count($calendarCells) / 7) * 7, null);
    $calendarWeeks = array_chunk($calendarCells, 7);
@endphp

<x-filament::page>
    <div class="dashboard-wrap">
        <div class="dashboard-hero">
            <div class="dashboard-hero-content">
                <h1>Selamat Datang, {{ $name }}</h1>
                <p>Dashboard Admin MI Al-Huda Citatah. Kelola operasional sekolah dengan mudah.</p>
            </div>
            <div class="dashboard-hero-action">
                <a class="dashboard-hero-btn" href="{{ route('filament.admin.resources.data-gurus.create') }}">
                    Tambah Data Guru
                </a>
            </div>
        </div>
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4z" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M4 20a8 8 0 0 1 16 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-label">Total Guru</div>
                <div class="card-value">{{ $stats['total_guru'] }}</div>
                <div class="card-meta">+2 Baru</div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="6.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M12 5.5v13M5.5 12h13" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-label">Ekskul Aktif</div>
                <div class="card-value">{{ $stats['ekskul_aktif'] }}</div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 5h10v4a5 5 0 0 1-10 0z" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M9 19h6M12 14v5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-label">Program Unggulan</div>
                <div class="card-value">{{ $stats['program_unggulan'] }}</div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 4h9l3 3v13H6z" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M9 11h6M9 15h6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-label">Berita Terbit</div>
                <div class="card-value">{{ $stats['berita_terbit'] }}</div>
                <div class="card-meta">+12 bln ini</div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 10a5 5 0 0 0 10 0V6a5 5 0 0 0-10 0z" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M8 10h8M12 12v6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-label">Total Admin</div>
                <div class="card-value">{{ $stats['total_admin'] }}</div>
            </div>
        </div>

        <div class="dashboard-lower">
            <div class="ppdb-panel">
                <div class="ppdb-panel-head">
                    <div>
                        <h3>Manajemen Konten PPDB</h3>
                        <p>Pengaturan pendaftaran dan media informasi siswa baru.</p>
                    </div>
                    <a class="ppdb-panel-link" href="{{ $ppdbEditUrl }}">Kelola PPDB</a>
                </div>

                <div class="ppdb-panel-card">
                    <div class="ppdb-subtitle">
                        <span class="ppdb-subtitle-icon">⚙</span>
                        Pengaturan Status Pendaftaran
                    </div>
                    <div class="ppdb-status-grid" x-data="{
                        onlineOpen: @entangle('ppdbOnlineOpen'),
                        offlineOpen: @entangle('ppdbOfflineOpen'),
                        allClosed: @entangle('ppdbAllClosed')
                    }">
                        <div class="ppdb-status-card">
                            <div class="ppdb-status-title">Status Pendaftaran Online</div>
                            <div class="ppdb-status-toggle">
                                <span class="ppdb-toggle" :class="{ 'is-on': onlineOpen }">
                                    <span class="ppdb-toggle-knob"></span>
                                </span>
                                <span class="ppdb-status-text">Nonaktif/Aktif</span>
                            </div>
                            <button
                                class="ppdb-toggle-hit"
                                type="button"
                                @click="onlineOpen = !onlineOpen; allClosed = !(onlineOpen || offlineOpen); $wire.togglePpdbStatus('online_open', onlineOpen)"
                            ></button>
                        </div>
                        <div class="ppdb-status-card">
                            <div class="ppdb-status-title">Status Pendaftaran Offline</div>
                            <div class="ppdb-status-toggle">
                                <span class="ppdb-toggle" :class="{ 'is-on': offlineOpen }">
                                    <span class="ppdb-toggle-knob"></span>
                                </span>
                                <span class="ppdb-status-text">Nonaktif/Aktif</span>
                            </div>
                            <button
                                class="ppdb-toggle-hit"
                                type="button"
                                @click="offlineOpen = !offlineOpen; allClosed = !(onlineOpen || offlineOpen); $wire.togglePpdbStatus('offline_open', offlineOpen)"
                            ></button>
                        </div>
                        <div class="ppdb-status-card">
                            <div class="ppdb-status-title">Status Semua Pendaftaran</div>
                            <div class="ppdb-status-toggle">
                                <span class="ppdb-toggle" :class="{ 'is-on': !allClosed }">
                                    <span class="ppdb-toggle-knob"></span>
                                </span>
                                <span class="ppdb-status-text">Nonaktif/Aktif</span>
                            </div>
                            <button
                                class="ppdb-toggle-hit"
                                type="button"
                                @click="
                                    allClosed = !allClosed;
                                    onlineOpen = !allClosed;
                                    offlineOpen = !allClosed;
                                    $wire.togglePpdbStatus('closing_active', allClosed)
                                "
                            ></button>
                        </div>
                    </div>

                    <div class="ppdb-divider"></div>

                    <div class="ppdb-info-grid">
                        <div class="ppdb-info-block">
                            <div class="ppdb-info-label">Media Promosi</div>
                            <div class="ppdb-upload-card">
                                @php
                                    $brochurePreview = null;
                                    if (isset($ppdbBrochureUpload) && $ppdbBrochureUpload && method_exists($ppdbBrochureUpload, 'temporaryUrl')) {
                                        $brochurePreview = $ppdbBrochureUpload->temporaryUrl();
                                    } elseif (! empty($ppdbBrochurePath)) {
                                        $brochurePreview = \Illuminate\Support\Facades\Storage::url($ppdbBrochurePath);
                                    }
                                @endphp
                                @if ($brochurePreview)
                                    <a class="ppdb-upload-link" href="{{ $brochurePreview }}" target="_blank" rel="noreferrer">
                                        <img src="{{ $brochurePreview }}" alt="Brosur PPDB" />
                                        <span>Media promosi tersimpan</span>
                                    </a>
                                @else
                                    <div class="ppdb-upload-placeholder">
                                        <div class="ppdb-upload-icon">⬆</div>
                                        <div>Unggah Media Promosi</div>
                                    </div>
                                @endif
                                <label class="ppdb-file">
                                    <span>Pilih file</span>
                                    <input class="ppdb-file-input" type="file" wire:model="ppdbBrochureUpload" accept="image/*" />
                                </label>
                            </div>
                        </div>
                        <div class="ppdb-info-block">
                            <div class="ppdb-info-label">Tautan Pendaftaran</div>
                            <div class="ppdb-info-title">Link Formulir Online</div>
                            <input
                                class="ppdb-input"
                                type="url"
                                placeholder="https://forms.gle/..."
                                wire:model.defer="ppdbFormLink"
                            />
                            @if ($ppdbFormLink)
                                <a class="ppdb-info-preview" href="{{ $ppdbFormLink }}" target="_blank" rel="noreferrer">
                                    {{ $ppdbFormLink }}
                                </a>
                            @endif
                            <div class="ppdb-save ppdb-save-inline">
                                <button class="ppdb-save-btn" type="button" wire:click="savePpdbQuickSettings">
                                    Simpan Seluruh Perubahan
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="calendar-panel">
                <div class="calendar-head">
                    <h3>Kalender Akademik</h3>
                    <div class="calendar-head-meta">
                        <span id="dashboard-calendar-label">{{ $calendarLabel }}</span>
                        <small id="dashboard-calendar-clock"></small>
                    </div>
                </div>
                <div class="calendar-card">
                    <div class="calendar-grid" id="dashboard-calendar-grid">
                        <div class="calendar-weekdays">
                            <span>MIN</span>
                            <span>SEN</span>
                            <span>SEL</span>
                            <span>RAB</span>
                            <span>KAM</span>
                            <span>JUM</span>
                            <span>SAB</span>
                        </div>
                        @foreach ($calendarWeeks as $week)
                            <div class="calendar-row">
                                @foreach ($week as $dayIndex => $day)
                                    @php $isWeekend = $day && ($dayIndex === 0 || $dayIndex === 6); @endphp
                                    <span class="calendar-day {{ $day === (int) now()->day ? 'is-today' : '' }} {{ $isWeekend ? 'is-weekend' : '' }}">
                                        {{ $day ?: '' }}
                                    </span>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament::page>

@push('styles')
    <style>
        .dashboard-wrap {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }
        .dashboard-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            padding: 26px 30px;
            border-radius: 26px;
            background: linear-gradient(110deg, #3c8c4a 0%, #4e9f57 55%, #3e7b48 100%);
            position: relative;
            overflow: hidden;
            color: #f7fff9;
            box-shadow: 0 20px 40px rgba(31, 98, 55, 0.25);
        }
        .dashboard-hero::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -30px;
            width: 220px;
            height: 220px;
            border-radius: 40px;
            background: rgba(255, 255, 255, 0.08);
            transform: rotate(18deg);
        }
        .dashboard-hero-content {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }
        .dashboard-hero-content h1 {
            font-size: clamp(1.6rem, 2.6vw, 2.2rem);
            margin: 10px 0 6px;
            font-weight: 700;
        }
        .dashboard-hero-content p {
            margin: 0;
            color: #e1f4e5;
            font-size: 0.95rem;
        }
        .dashboard-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 700;
        }
        .dashboard-hero-action {
            position: relative;
            z-index: 1;
        }
        .dashboard-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 14px;
            background: #f4fff5;
            color: #2f7a43;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .dashboard-header h2 {
            font-size: 1.6rem;
            margin: 0 0 4px;
        }
        .dashboard-header p {
            color: #6b7280;
            margin: 0;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .dashboard-card {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid #e9eef3;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
            text-align: left;
            position: relative;
            overflow: hidden;
        }
        .dashboard-card::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: #63d96b;
        }
        .dashboard-lower {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.8fr);
            gap: 24px;
        }
        .ppdb-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }
        .ppdb-panel-head h3 {
            margin: 0 0 4px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
        }
        .ppdb-panel-head p {
            margin: 0;
            color: #6b7280;
            font-size: 0.88rem;
        }
        .ppdb-panel-link {
            padding: 10px 14px;
            border-radius: 12px;
            background: #e8f6ea;
            color: #1f7a3b;
            text-decoration: none;
            font-weight: 600;
        }
        .ppdb-panel-card {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid #e9eef3;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
        }
        .ppdb-subtitle {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #9aa4b2;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .ppdb-subtitle-icon {
            width: 28px;
            height: 28px;
            border-radius: 10px;
            background: #eef7f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #2f855a;
        }
        .ppdb-status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }
        .ppdb-status-card {
            padding: 14px;
            border-radius: 14px;
            border: 1px solid #eef2f6;
            background: #f8fafc;
            position: relative;
        }
        .ppdb-status-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 10px;
            color: #1f2937;
        }
        .ppdb-status-toggle {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: #64748b;
        }
        .ppdb-toggle-hit {
            position: absolute;
            inset: 0;
            background: transparent;
            border: 0;
            cursor: pointer;
        }
        .ppdb-toggle {
            width: 44px;
            height: 24px;
            border-radius: 999px;
            background: #e2e8f0;
            position: relative;
            transition: background 0.2s ease;
        }
        .ppdb-toggle-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
            transition: transform 0.2s ease;
        }
        .ppdb-toggle.is-on {
            background: #48b760;
        }
        .ppdb-toggle.is-on .ppdb-toggle-knob {
            transform: translateX(20px);
        }
        .ppdb-status-text {
            font-size: 0.85rem;
        }
        .ppdb-divider {
            height: 1px;
            background: #eef2f6;
            margin: 18px 0;
        }
        .ppdb-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .ppdb-info-label {
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #9aa4b2;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .ppdb-info-title {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .ppdb-info-link {
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-weight: 600;
            color: #0f172a;
            word-break: break-all;
            text-decoration: none;
        }
        .ppdb-info-preview {
            display: inline-flex;
            margin-top: 8px;
            font-size: 0.85rem;
            color: #3b6c53;
            text-decoration: none;
            word-break: break-all;
        }
        .ppdb-input {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 10px 12px;
            font-weight: 600;
            color: #0f172a;
        }
        .ppdb-info-empty {
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px dashed #e2e8f0;
            color: #94a3b8;
        }
        .ppdb-upload-card {
            border-radius: 14px;
            background: #f8fafc;
            border: 1px dashed #d7e2da;
            padding: 12px;
            text-align: center;
            color: #64748b;
            display: grid;
            gap: 8px;
            position: relative;
        }
        .ppdb-upload-link {
            display: grid;
            gap: 8px;
            color: inherit;
            text-decoration: none;
        }
        .ppdb-upload-card img {
            width: 100%;
            max-height: 160px;
            object-fit: cover;
            border-radius: 12px;
        }
        .ppdb-upload-placeholder {
            display: grid;
            place-items: center;
            gap: 6px;
            padding: 14px;
            color: #94a3b8;
        }
        .ppdb-file {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            background: #e8f6ea;
            color: #1f7a3b;
            font-weight: 600;
            cursor: pointer;
        }
        .ppdb-file-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 0;
            height: 0;
        }
        .ppdb-upload-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #eef7f0;
            color: #2f855a;
            display: grid;
            place-items: center;
            font-weight: 700;
        }
        .ppdb-save {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
        }
        .ppdb-save-inline {
            margin-top: 14px;
            justify-content: flex-start;
        }
        .ppdb-save-btn {
            padding: 12px 18px;
            border-radius: 12px;
            background: #4aa45a;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            border: 0;
            cursor: pointer;
        }
        .calendar-panel h3 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
        }
        .calendar-panel span {
            color: #16a34a;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .calendar-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }
        .calendar-head-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }
        #dashboard-calendar-clock {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
        }
        .calendar-card {
            background: #fff;
            border-radius: 20px;
            padding: 18px;
            border: 1px solid #e9eef3;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
        }
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            text-transform: uppercase;
            font-size: 0.7rem;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .calendar-weekdays span:nth-child(1),
        .calendar-weekdays span:nth-child(7) {
            color: #ef4444;
        }
        .calendar-row {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 8px;
        }
        .calendar-day {
            display: grid;
            place-items: center;
            padding: 8px 0;
            border-radius: 10px;
            font-weight: 600;
            color: #0f172a;
            background: #f8fafc;
        }
        .calendar-day.is-weekend {
            color: #ef4444;
        }
        .calendar-day.is-today {
            background: #e6f6ea;
            color: #1f7a3b;
        }
        .calendar-day.is-primary {
            background: #4aa45a;
            color: #fff;
        }
        .calendar-day.is-warning {
            background: #fff3e5;
            color: #f97316;
            border: 1px solid #fed7aa;
        }
        .calendar-events {
            display: grid;
            gap: 12px;
            margin-top: 16px;
        }
        .calendar-event {
            padding: 12px 14px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .calendar-event-title {
            font-weight: 700;
            margin-bottom: 4px;
        }
        .calendar-event-date {
            color: #64748b;
            font-size: 0.85rem;
        }
        .calendar-event.warning {
            border-left: 4px solid #fb923c;
            background: #fff7ed;
        }
        .calendar-event.info {
            border-left: 4px solid #60a5fa;
            background: #eff6ff;
        }
        @media (max-width: 1024px) {
            .dashboard-lower {
                grid-template-columns: 1fr;
            }
        }
        .card-icon {
            width: 46px;
            height: 46px;
            margin: 0 auto 10px;
            border-radius: 14px;
            background: rgba(47, 133, 90, 0.1);
            color: #2f855a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .card-icon svg {
            width: 22px;
            height: 22px;
        }
        .card-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .card-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
        }
        .card-meta {
            font-size: 0.8rem;
            color: #16a34a;
            font-weight: 600;
            margin-top: 4px;
        }
        .chart-card {
            background: #fff;
            border-radius: 18px;
            padding: 20px 24px 24px;
            border: 1px solid #e9eef3;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .chart-heading {
            min-width: 220px;
        }
        .chart-header h3 {
            margin: 0 0 4px;
        }
        .chart-header p {
            margin: 0;
            color: #6b7280;
        }
        .chart-controls {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }
        .chart-tabs {
            display: inline-flex;
            gap: 6px;
            padding: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }
        .chart-tab {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
        }
        .chart-tab.is-active {
            background: #e7f5ec;
            color: #15803d;
        }
        .chart-select select {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            font-weight: 600;
            color: #1f2937;
            background: #fff;
        }
        .chart-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }
        .chart-compare {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 12px;
            background: #e7f5ec;
            color: #15803d;
            font-weight: 600;
            text-decoration: none;
        }
        .chart-actions-right {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .chart-btn {
            border-radius: 10px;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-weight: 600;
            color: #1f2937;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .chart-btn svg {
            width: 16px;
            height: 16px;
        }
        .chart-range {
            font-weight: 600;
            color: #334155;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .chart-canvas {
            background: #f9fbf9;
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #eef2f6;
        }
        .chart-canvas svg {
            width: 100%;
            height: auto;
        }
        .chart-legend {
            display: flex;
            gap: 18px;
            justify-content: center;
            margin-top: 12px;
            color: #64748b;
            font-size: 0.85rem;
        }
        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .legend-dot.primary {
            background: #5bbf72;
        }
        .legend-dot.secondary {
            background: #9be3b0;
        }
        .chart-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(84px, 1fr));
            gap: 10px;
            margin-top: 18px;
        }
        .chart-stat {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .chart-stat-month {
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 600;
        }
        .chart-stat-value {
            font-size: 1rem;
            font-weight: 700;
            color: #1f2937;
        }

        html.dark .dashboard-hero {
            background: linear-gradient(110deg, #111111 0%, #1a1a1a 55%, #121212 100%);
            color: #f3f4f6;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }
        html.dark .dashboard-hero::after {
            background: rgba(255, 255, 255, 0.04);
        }
        html.dark .dashboard-hero-content p {
            color: #cbd5e1;
        }
        html.dark .dashboard-hero-btn {
            background: #0f0f0f;
            color: #86efac;
            border-color: #262626;
        }

        html.dark .dashboard-card,
        html.dark .ppdb-panel-card,
        html.dark .calendar-card,
        html.dark .chart-card {
            background: #0b0b0b;
            border-color: #1f1f1f;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
        }
        html.dark .card-value,
        html.dark .ppdb-panel-head h3,
        html.dark .calendar-panel h3,
        html.dark .chart-header h3,
        html.dark .ppdb-status-title,
        html.dark .ppdb-info-title,
        html.dark .calendar-day,
        html.dark .chart-stat-value {
            color: #f3f4f6;
        }
        html.dark .ppdb-panel-head p,
        html.dark .card-label,
        html.dark .calendar-weekdays,
        html.dark #dashboard-calendar-clock,
        html.dark .chart-header p,
        html.dark .chart-stat-month,
        html.dark .ppdb-info-label,
        html.dark .ppdb-status-text {
            color: #9ca3af;
        }

        html.dark .ppdb-status-card,
        html.dark .ppdb-upload-card,
        html.dark .ppdb-info-empty,
        html.dark .chart-stat,
        html.dark .chart-canvas {
            background: #111111;
            border-color: #262626;
        }
        html.dark .calendar-day {
            background: #111111;
        }
        html.dark .calendar-day.is-today {
            background: #16351f;
            color: #86efac;
        }
        html.dark .calendar-day.is-weekend {
            color: #f87171;
        }

        html.dark .ppdb-panel-link,
        html.dark .ppdb-file,
        html.dark .ppdb-save-btn,
        html.dark .chart-compare {
            background: #16351f;
            color: #86efac;
            border-color: #1f3d29;
        }
        html.dark .ppdb-input,
        html.dark .chart-select select,
        html.dark .chart-range,
        html.dark .chart-btn {
            background: #0f0f0f;
            border-color: #262626;
            color: #e5e7eb;
        }
        html.dark .ppdb-info-preview,
        html.dark .chart-tab.is-active {
            color: #86efac;
        }
        html.dark .chart-tabs {
            background: #111111;
            border-color: #262626;
        }
        html.dark .chart-tab {
            color: #9ca3af;
        }

        /* warna backrond dark concept for admin dashboard */
        html.dark .fi-page-content {
            background:
                radial-gradient(1200px 600px at 75% -10%, rgba(34, 197, 94, 0.12), transparent 60%),
                radial-gradient(900px 500px at 10% 110%, rgba(16, 185, 129, 0.08), transparent 60%),
                #020409;
        }
        html.dark .dashboard-wrap {
            gap: 22px;
        }
        html.dark .dashboard-hero {
            border: 1px solid rgba(34, 197, 94, 0.25);
            background:
                linear-gradient(120deg, rgba(10, 18, 14, 0.98), rgba(13, 26, 18, 0.95)),
                radial-gradient(500px 200px at 75% 0%, rgba(74, 222, 128, 0.2), transparent 70%);
            box-shadow:
                inset 0 1px 0 rgba(134, 239, 172, 0.16),
                0 24px 50px rgba(0, 0, 0, 0.55);
        }
        html.dark .dashboard-hero h1 {
            letter-spacing: -0.01em;
        }
        html.dark .dashboard-hero-btn {
            background: linear-gradient(120deg, #0f2719, #12341f);
            color: #bbf7d0;
            border: 1px solid rgba(74, 222, 128, 0.35);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.22);
        }
        html.dark .dashboard-hero-btn:hover {
            filter: brightness(1.08);
        }

        html.dark .dashboard-card,
        html.dark .ppdb-panel-card,
        html.dark .calendar-card,
        html.dark .chart-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            background:
                linear-gradient(180deg, rgba(10, 14, 20, 0.95), rgba(7, 11, 16, 0.95));
            box-shadow:
                inset 0 1px 0 rgba(148, 163, 184, 0.08),
                0 20px 36px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(8px);
        }
        html.dark .dashboard-card::after {
            height: 3px;
            background: linear-gradient(90deg, #4ade80, #22c55e, #16a34a);
            box-shadow: 0 0 12px rgba(34, 197, 94, 0.45);
        }
        html.dark .card-icon {
            background: rgba(34, 197, 94, 0.12);
            color: #86efac;
            border: 1px solid rgba(74, 222, 128, 0.22);
        }
        html.dark .card-meta {
            color: #4ade80;
        }

        html.dark .ppdb-status-card,
        html.dark .ppdb-upload-card,
        html.dark .ppdb-info-empty,
        html.dark .chart-stat,
        html.dark .chart-canvas {
            background: #0a0f16;
            border-color: rgba(148, 163, 184, 0.18);
        }
        html.dark .ppdb-divider {
            background: rgba(148, 163, 184, 0.14);
        }
        html.dark .ppdb-panel-link {
            border: 1px solid rgba(74, 222, 128, 0.3);
        }
        html.dark .ppdb-save-btn {
            background: linear-gradient(120deg, #14532d, #166534);
            color: #dcfce7;
            border: 1px solid rgba(74, 222, 128, 0.3);
            box-shadow: 0 10px 20px rgba(22, 163, 74, 0.25);
        }
        html.dark .ppdb-save-btn:hover {
            filter: brightness(1.06);
        }
        html.dark .ppdb-input {
            background: #070b12;
            border-color: rgba(148, 163, 184, 0.22);
        }

        html.dark .calendar-card {
            border-color: rgba(34, 197, 94, 0.25);
        }
        html.dark .calendar-weekdays span:nth-child(1),
        html.dark .calendar-weekdays span:nth-child(7) {
            color: #f87171;
        }
        html.dark .calendar-day {
            border: 1px solid rgba(148, 163, 184, 0.12);
        }
        html.dark .calendar-day.is-today {
            border-color: rgba(74, 222, 128, 0.45);
            box-shadow: 0 0 0 1px rgba(74, 222, 128, 0.15), 0 6px 16px rgba(22, 163, 74, 0.25);
        }
    </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
            ];
            const weekdayLabels = ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'];
            let lastRenderedDateKey = null;

            function buildCalendarRows(now) {
                const year = now.getFullYear();
                const month = now.getMonth();
                const firstDay = new Date(year, month, 1);
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const startDow = firstDay.getDay();
                const today = now.getDate();

                const cells = [];
                for (let i = 0; i < startDow; i++) cells.push(null);
                for (let day = 1; day <= daysInMonth; day++) cells.push(day);
                while (cells.length % 7 !== 0) cells.push(null);

                const weeks = [];
                for (let i = 0; i < cells.length; i += 7) weeks.push(cells.slice(i, i + 7));

                const weekdaysHtml = `
                    <div class="calendar-weekdays">
                        ${weekdayLabels.map((label) => `<span>${label}</span>`).join('')}
                    </div>
                `;

                const weeksHtml = weeks.map((week) => `
                    <div class="calendar-row">
                        ${week.map((day, dayIndex) => {
                            const isWeekend = day && (dayIndex === 0 || dayIndex === 6);
                            const isToday = day === today;
                            const classes = [
                                'calendar-day',
                                isToday ? 'is-today' : '',
                                isWeekend ? 'is-weekend' : '',
                            ].filter(Boolean).join(' ');

                            return `<span class="${classes}">${day ?? ''}</span>`;
                        }).join('')}
                    </div>
                `).join('');

                return {
                    label: `${monthNames[month].toUpperCase()} ${year}`,
                    html: weekdaysHtml + weeksHtml,
                };
            }

            function updateDashboardCalendar() {
                const grid = document.getElementById('dashboard-calendar-grid');
                const label = document.getElementById('dashboard-calendar-label');
                const clock = document.getElementById('dashboard-calendar-clock');

                if (!grid || !label || !clock) {
                    return;
                }

                const now = new Date();
                const dateKey = `${now.getFullYear()}-${now.getMonth()}-${now.getDate()}`;

                if (dateKey !== lastRenderedDateKey) {
                    const calendar = buildCalendarRows(now);
                    label.textContent = calendar.label;
                    grid.innerHTML = calendar.html;
                    lastRenderedDateKey = dateKey;
                }

                clock.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                });
            }

            function initDashboardCalendar() {
                updateDashboardCalendar();

                if (window.dashboardCalendarTimer) {
                    clearInterval(window.dashboardCalendarTimer);
                }

                window.dashboardCalendarTimer = setInterval(updateDashboardCalendar, 1000);
            }

            document.addEventListener('DOMContentLoaded', initDashboardCalendar);
            document.addEventListener('livewire:navigated', initDashboardCalendar);
        })();
    </script>
@endpush
