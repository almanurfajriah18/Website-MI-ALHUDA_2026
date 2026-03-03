<?php

namespace App\Filament\Pages;

use App\Models\Berita;
use App\Models\DataGuru;
use App\Models\Ekstrakurikuler;
use App\Models\PpdbSetting;
use App\Models\ProgramUnggulan;
use App\Models\User;
use App\Models\WebsiteVisit;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class Dashboard extends Page
{
    use WithFileUploads;

    protected string $view = 'filament.pages.dashboard';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    public ?PpdbSetting $ppdbSetting = null;
    public bool $ppdbOnlineOpen = true;
    public bool $ppdbOfflineOpen = true;
    public bool $ppdbAllClosed = false;
    public ?string $ppdbFormLink = null;
    public $ppdbBrochureUpload = null;
    public ?string $ppdbBrochurePath = null;

    public function mount(): void
    {
        $this->ppdbSetting = PpdbSetting::query()->first();

        if (! $this->ppdbSetting) {
            $this->ppdbSetting = PpdbSetting::query()->create([]);
        }

        $this->syncPpdbFromModel();
    }

    public function getViewData(): array
    {
        $period = request()->string('period', 'month')->toString();
        $compare = request()->boolean('compare');
        $currentYear = now()->year;
        $startYear = 2026;
        $endYear = $currentYear + 1;

        $availableYears = range($endYear, $startYear);

        $selectedYear = (int) request()->integer('year', $currentYear);
        if (! in_array($selectedYear, $availableYears, true)) {
            $selectedYear = $currentYear;
        }

        $yearStart = Carbon::create($selectedYear, 1, 1)->startOfDay();
        $yearEnd = Carbon::create($selectedYear, 12, 31)->endOfDay();
        $yearVisits = (int) WebsiteVisit::query()
            ->whereBetween('date', [$yearStart, $yearEnd])
            ->sum('count');

        [$periodStats] = $this->buildPeriodStats($period, $yearStart, $yearEnd);
        $compareStats = [];
        if ($compare && $period !== 'year') {
            $compareStart = $yearStart->copy()->subYear();
            $compareEnd = $yearEnd->copy()->subYear();
            [$compareStats] = $this->buildPeriodStats($period, $compareStart, $compareEnd);
        }

        return [
            'stats' => [
                'total_guru' => DataGuru::count(),
                'ekskul_aktif' => Ekstrakurikuler::count(),
                'program_unggulan' => ProgramUnggulan::count(),
                'berita_terbit' => Berita::where('status', 'published')->count(),
                'visitor' => $yearVisits,
                'total_admin' => User::count(),
            ],
            'periodStats' => $periodStats,
            'compareStats' => $compareStats,
            'period' => $period,
            'compare' => $compare,
            'selectedYear' => $selectedYear,
            'availableYears' => $availableYears,
        ];
    }

    public function getTitle(): string
    {
        return '';
    }

    public function getHeading(): string
    {
        return '';
    }

    private function buildPeriodStats(string $period, Carbon $start, Carbon $end): array
    {
        $period = in_array($period, ['month', 'year'], true) ? $period : 'month';

        if ($period === 'year') {
            $startYear = $start->year - 4;
            $stats = [];
            for ($year = $startYear; $year <= $start->year; $year++) {
                $rangeStart = Carbon::create($year, 1, 1)->startOfDay();
                $rangeEnd = Carbon::create($year, 12, 31)->endOfDay();
                $total = (int) WebsiteVisit::query()
                    ->whereBetween('date', [$rangeStart, $rangeEnd])
                    ->sum('count');

                $stats[] = [
                    'label' => (string) $year,
                    'value' => $total,
                ];
            }

            return [$stats, []];
        }

        $visits = WebsiteVisit::query()
            ->whereBetween('date', [$start, $end])
            ->get(['date', 'count']);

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

        foreach ($visits as $visit) {
            $month = Carbon::parse($visit->date)->month;
            $label = $monthMap[$month] ?? null;
            if ($label) {
                $buckets[$label] += (int) $visit->count;
            }
        }

        $stats = [];
        foreach ($labels as $label) {
            $stats[] = [
                'label' => $label,
                'value' => $buckets[$label] ?? 0,
            ];
        }

        return [$stats, []];
    }

    public function togglePpdbStatus(string $field, ?bool $nextState = null): void
    {
        if (! $this->ppdbSetting) {
            return;
        }

        if ($field === 'online_open') {
            $onlineOpen = $nextState ?? (! $this->ppdbOnlineOpen);
            $offlineOpen = $this->ppdbOfflineOpen;
            $allClosed = (! $onlineOpen) && (! $offlineOpen);
            $this->updatePpdbSetting([
                'online_open' => $onlineOpen,
                'closing_active' => $allClosed,
            ]);
            return;
        }

        if ($field === 'offline_open') {
            $offlineOpen = $nextState ?? (! $this->ppdbOfflineOpen);
            $onlineOpen = $this->ppdbOnlineOpen;
            $allClosed = (! $onlineOpen) && (! $offlineOpen);
            $this->updatePpdbSetting([
                'offline_open' => $offlineOpen,
                'closing_active' => $allClosed,
            ]);
            return;
        }

        if ($field === 'closing_active') {
            $allClosed = $nextState ?? (! $this->ppdbAllClosed);
            $this->updatePpdbSetting([
                'closing_active' => $allClosed,
                'online_open' => $allClosed ? false : true,
                'offline_open' => $allClosed ? false : true,
            ]);
        }
    }

    private function updatePpdbSetting(array $payload): void
    {
        if (! $this->ppdbSetting) {
            return;
        }

        $this->ppdbSetting->fill($payload);
        $this->ppdbSetting->save();
        $this->ppdbSetting->refresh();
        $this->syncPpdbFromModel();
    }

    public function savePpdbQuickSettings(): void
    {
        if (! $this->ppdbSetting) {
            return;
        }

        $this->validate([
            'ppdbFormLink' => ['nullable', 'url'],
            'ppdbBrochureUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($this->ppdbBrochureUpload) {
            if ($this->ppdbSetting->brochure) {
                Storage::disk('public')->delete($this->ppdbSetting->brochure);
            }
            $this->ppdbSetting->brochure = $this->ppdbBrochureUpload->store('ppdb', 'public');
            $this->ppdbBrochureUpload = null;
        }

        $this->ppdbSetting->google_form_link = $this->ppdbFormLink;
        $this->ppdbSetting->save();
        $this->ppdbSetting->refresh();
        $this->syncPpdbFromModel();

        Notification::make()
            ->title('Berhasil disimpan')
            ->success()
            ->send();
    }

    private function syncPpdbFromModel(): void
    {
        if (! $this->ppdbSetting) {
            return;
        }

        $this->ppdbOnlineOpen = (bool) ($this->ppdbSetting->online_open ?? true);
        $this->ppdbOfflineOpen = (bool) ($this->ppdbSetting->offline_open ?? true);

        $legacyClosed = (bool) ($this->ppdbSetting->closing_active ?? false);
        $computedClosed = (! $this->ppdbOnlineOpen) && (! $this->ppdbOfflineOpen);
        $this->ppdbAllClosed = $legacyClosed || $computedClosed;

        // Jaga data lama tetap sinkron agar status di dashboard dan halaman PPDB selalu sama.
        if ($legacyClosed !== $this->ppdbAllClosed) {
            $this->ppdbSetting->closing_active = $this->ppdbAllClosed;
            $this->ppdbSetting->saveQuietly();
        }

        $this->ppdbFormLink = $this->ppdbSetting->google_form_link;
        $this->ppdbBrochurePath = $this->ppdbSetting->brochure;
    }
}
