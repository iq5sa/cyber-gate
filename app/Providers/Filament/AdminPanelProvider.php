<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\DashboardStats;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use MWGuerra\FileManager\FileManagerPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->font("Noto Sans Arabic")

            ->colors([
                'primary' => "#3657CD",
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                DashboardStats::class,
            ])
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

            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn () => auth()->user()?->can('manage-files') ? view('filemanager::components.panel-sidebar') : '',
            )
            ->plugins([
                FileManagerPlugin::make()
                    // The panel sidebar is added by the render hook below, for admins only
//                    ->panelSidebarRootLabel('All Files')
//                    ->panelSidebarHeading('Folders')

                    // File Manager page (database mode)
                    ->fileManager()
                    ->fileManagerPageSidebar()
                    ->fileManagerSidebarRootLabel('Root')
                    ->fileManagerSidebarHeading('Folders')
                    ->fileManagerNavigation(
                        icon: 'heroicon-o-folder',
                        label: 'Files',
                        sort: 1,
                        group: 'Content'
                    )

                    // File System page (storage mode, read-only)
                    ->fileSystem()
                    ->fileSystemPageSidebar()
                    ->fileSystemSidebarRootLabel('Storage Root')
                    ->fileSystemSidebarHeading('Directories')
                    ->fileSystemNavigation(
                        icon: 'heroicon-o-server-stack',
                        label: 'Storage',
                        sort: 2,
                        group: 'Content'
                    )

                    // Disable demo page
                    ->withoutSchemaExample(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
