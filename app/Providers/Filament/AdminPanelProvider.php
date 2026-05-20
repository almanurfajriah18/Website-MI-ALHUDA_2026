<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use App\Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Illuminate\Support\HtmlString;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->passwordReset()

            // Warna utama panel
            ->colors([
                'primary' => Color::Green,
                'success' => Color::Green,
                'warning' => Color::Green,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')

            // Lebarkan konten panel
            ->maxContentWidth(Width::Full)

            // Logo
            ->brandLogo(asset('img/logo.png'))
            ->brandLogoHeight('3rem') // atur tinggi logo

            // Nama di samping logo
            ->brandName("MI AL-HUDA\nCITATAH")

            // Favicon
            ->favicon(asset('img/logosaja.png'))

            // Discover Resources, Pages, Widgets
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // Halaman dashboard
            ->pages([
                Dashboard::class,
            ])

            // Widgets
            ->widgets([])

            // Middleware
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            // Middleware Auth
            ->authMiddleware([
                Authenticate::class,
            ])

            // Navigation Groups
            ->navigationGroups([
                NavigationGroup::make()->label('ProfileSekolah'),
                NavigationGroup::make()->label('ProfileGuru'),
                NavigationGroup::make()->label('Kegiatan'),
                NavigationGroup::make()->label('Berita'),
                NavigationGroup::make()->label('PPDB'),
                NavigationGroup::make()->label(label: 'Default'),
            ])
            ->renderHook(PanelsRenderHook::GLOBAL_SEARCH_BEFORE, fn () => new HtmlString('
                <div class="admin-topbar-meta">
                    <div class="admin-topbar-date">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 3v3M16 3v3M3 10h18M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>' . now()->locale('id')->translatedFormat('l, d F Y') . '</span>
                    </div>
                </div>
            '))
            ->renderHook(PanelsRenderHook::SIDEBAR_FOOTER, function () {
                $user = filament()->auth()->user();
                $name = $user ? filament()->getUserName($user) : 'Admin';
                $email = $user?->email ?? '';
                $initials = collect(explode(' ', trim($name)))
                    ->filter()
                    ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
                    ->take(2)
                    ->implode('') ?: 'AD';

                return new HtmlString('
                    <div class="admin-sidebar-account" x-show="$store.sidebar.isOpen" x-data="{ controlsOpen: false, theme: localStorage.getItem(\'theme\') || \'' . filament()->getDefaultThemeMode()->value . '\' }" x-on:theme-changed.window="theme = $event.detail">
                        <div class="admin-sidebar-profile-card">
                            <div class="admin-sidebar-profile-avatar">' . e($initials) . '</div>
                            <div class="admin-sidebar-profile-text">
                                <div class="admin-sidebar-profile-name">' . e($name) . '</div>
                                <div class="admin-sidebar-profile-email">' . e($email) . '</div>
                            </div>
                            <button type="button" class="admin-sidebar-profile-toggle" aria-label="Tampilkan menu akun" x-on:click="controlsOpen = ! controlsOpen" x-bind:aria-expanded="controlsOpen.toString()" x-bind:class="{ \'is-open\': controlsOpen }">
                                <svg class="admin-sidebar-profile-chevron" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m8 10 4 4 4-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="admin-sidebar-control-card" x-cloak x-show="controlsOpen" x-transition>
                            <button type="button" aria-label="Mode siang" x-on:click="theme = \'light\'; $dispatch(\'theme-changed\', theme)" x-bind:class="{ \'is-active\': theme === \'light\' }">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V2M12 22v-2M4 12H2M22 12h-2M5.64 5.64 4.22 4.22M19.78 19.78l-1.42-1.42M18.36 5.64l1.42-1.42M4.22 19.78l1.42-1.42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                                <span>Mode siang</span>
                                <span class="admin-sidebar-switch" aria-hidden="true"></span>
                            </button>
                            <button type="button" aria-label="Mode malam" x-on:click="theme = \'dark\'; $dispatch(\'theme-changed\', theme)" x-bind:class="{ \'is-active\': theme === \'dark\' }">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 7 7 0 1 0 20.5 15.5z" fill="currentColor"/></svg>
                                <span>Mode malam</span>
                                <span class="admin-sidebar-switch" aria-hidden="true"></span>
                            </button>

                            <form action="' . e(filament()->getLogoutUrl()) . '" method="post" class="admin-sidebar-logout">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <button type="submit" class="admin-sidebar-logout-button">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M10 17l5-5-5-5M15 12H3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 4h7a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                ');
            })
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => new HtmlString('
                <style>
                    :root {
                        --admin-card-bg: #ffffff;
                        --admin-card-border: rgba(15, 23, 42, 0.08);
                        --admin-card-text: #0f172a;
                        --admin-muted: #6b7280;
                        --admin-pill-bg: #f9fafb;
                        --admin-surface: #ffffff;
                        --admin-surface-2: #f8fafc;
                        --admin-line: #e2e8f0;
                        --admin-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
                        --admin-accent: #15803d;
                    }
                    html.dark {
                        --admin-card-bg: #0f172a;
                        --admin-card-border: rgba(148, 163, 184, 0.22);
                        --admin-card-text: #e5e7eb;
                        --admin-muted: #9ca3af;
                        --admin-pill-bg: rgba(148, 163, 184, 0.16);
                        --admin-surface: #0b0f15;
                        --admin-surface-2: #111827;
                        --admin-line: #1f2937;
                        --admin-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
                        --admin-accent: #4ade80;
                    }

                    html.dark .admin-card {
                        background: var(--admin-card-bg) !important;
                        border-color: var(--admin-card-border) !important;
                        color: var(--admin-card-text) !important;
                    }

                    html.dark .fi-topbar-ctn {
                        border-bottom: 1px solid var(--admin-line);
                        box-shadow: none;
                    }

                    html.dark .fi-topbar {
                        background: var(--admin-surface);
                    }

                    html.dark .fi-user-menu-trigger {
                        background: var(--admin-surface-2);
                        border-color: var(--admin-line);
                        box-shadow: none;
                    }

                    html.dark .admin-topbar-date {
                        background: var(--admin-surface-2);
                        border-color: var(--admin-line);
                        color: var(--admin-card-text);
                    }

                    html.dark .admin-topbar-date svg {
                        color: var(--admin-accent);
                    }

                    html.dark .fi-topbar-user-dropdown .fi-dropdown-panel {
                        background: var(--admin-surface);
                        border: 1px solid var(--admin-line);
                        box-shadow: var(--admin-shadow);
                    }

                    html.dark .fi-topbar-user-dropdown .fi-dropdown-header {
                        background: var(--admin-surface-2);
                        color: var(--admin-card-text);
                    }

                    html.dark .fi-topbar-user-dropdown .fi-dropdown-item:hover {
                        background: rgba(148, 163, 184, 0.12);
                    }

                    .fi-simple-layout {
                        min-height: 100vh;
                        background:
                            linear-gradient(180deg, rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.2)),
                            url("' . asset('img/gedungsekolah.jpeg') . '") center/cover no-repeat fixed;
                    }
                    .fi-simple-main {
                        background: rgba(255, 255, 255, 0.92);
                        backdrop-filter: blur(2px);
                        border-radius: 1rem;
                    }
                    .fi-main-ctn,
                    .fi-page,
                    .fi-page-content {
                        width: 100% !important;
                        max-width: 100% !important;
                        margin-inline: 0 !important;
                    }
                    .fi-topbar .fi-brand {
                        color: #15803d;
                        font-weight: 700;
                        white-space: pre-line;
                        line-height: 1.1;
                    }
                    .fi-main-ctn {
                        padding-inline: calc(1rem + 2qw) !important;
                    }
                    .fi-page-content {
                        padding-inline: calc(1rem + 2qw) !important;
                    }
                    .fi-form,
                    .fi-section {
                        max-width: 100% !important;
                    }
                    .fi-main {
                        max-width: 100% !important;
                        margin-left: 0 !important;
                        margin-right: 0 !important;
                        width: 100% !important;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-panel {
                        border-radius: 16px;
                        border: 1px solid rgba(15, 23, 42, 0.08);
                        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
                        overflow: hidden;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-header {
                        padding: 12px 16px;
                        background: #ffffff;
                        font-weight: 600;
                        color: #1f2937;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-list {
                        gap: 4px;
                        padding: 8px;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-item {
                        border-radius: 10px;
                        padding: 10px 12px;
                        transition: background-color 0.2s ease;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-item:hover {
                        background: rgba(21, 128, 61, 0.08);
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-item .fi-dropdown-item-label {
                        font-weight: 600;
                    }
                    .fi-topbar-user-dropdown .fi-dropdown-item .fi-dropdown-item-icon {
                        color: #15803d;
                    }
                    .fi-topbar-ctn {
                        border-bottom: 1px solid #eef2f6;
                        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
                    }
                    .fi-topbar {
                        padding: 12px 20px;
                        background: #fff;
                        gap: 16px;
                    }
                    .fi-topbar-end {
                        align-items: center;
                        gap: 12px;
                    }
                    .admin-topbar-meta {
                        display: inline-flex;
                        align-items: center;
                        gap: 10px;
                        margin-right: 4px;
                    }
                    .admin-topbar-date {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        padding: 8px 12px;
                        border-radius: 10px;
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        font-weight: 600;
                        color: #1f2937;
                        font-size: 0.85rem;
                    }
                    .admin-topbar-date svg {
                        width: 16px;
                        height: 16px;
                        color: #16a34a;
                    }
                    .fi-user-menu-trigger {
                        width: 48px;
                        height: 48px;
                        border-radius: 999px;
                        border: 3px solid #e8f4ec;
                        padding: 0;
                        background: #d8f0df;
                        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
                    }
                    .fi-user-avatar {
                        width: 42px !important;
                        height: 42px !important;
                        background: #d8f0df !important;
                        color: #14532d !important;
                        font-size: 1rem !important;
                        font-weight: 700;
                    }
                    .fi-topbar-open-sidebar-btn,
                    .fi-topbar-close-sidebar-btn {
                        border-radius: 12px;
                    }
                </style>
            '))
            ;
    }
}
