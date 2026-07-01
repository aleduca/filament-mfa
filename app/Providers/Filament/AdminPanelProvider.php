<?php

namespace App\Providers\Filament;

use App\Filament\Pages\MyProfile;
use App\Notifications\CustomVerifyEmailAuthentication;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// ZIW27G0FgY-Tla6F2JQlT
// 6HJKrETAKi-6QF6qdaASf
// Q5icNkd8Xa-WJ75En1lJu
// zbRG0eleun-Fd1d9GHxqj
// yMo5m8V4Fl-ihP6rW8Yy6
// KV1kwwiNvK-z4YfW8bstT
// HvlVOg9y94-PVIu6Hzw3z
// bM5mDElg7N-QC7VIvdcP8
class AdminPanelProvider extends PanelProvider
{
	public function panel(Panel $panel): Panel
	{
		return $panel
			->default()
			->id('admin')
			->profile(MyProfile::class)
			->path('admin')
			->viteTheme('resources/css/filament/admin/theme.css')
			->login()
			->brandLogo(asset('/images/logo.png'))
			->brandLogoHeight('6rem')
			->colors([
				'primary' => Color::Amber,
			])
			  ->multiFactorAuthentication([
			  	AppAuthentication::make()
			  		->codeWindow(5)
			  		->recoverable()
			  		->recoveryCodeCount(3)
			  		->regenerableRecoveryCodes(false)
			  		->brandName('Clube Full-Stack'),

			  	// codeNotification
			  	// sendCode
			  	EmailAuthentication::make()
			  			->codeNotification(CustomVerifyEmailAuthentication::class)
			  			->codeExpiryMinutes(10),
			  ], isRequired: false)
			->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
			->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
			->pages([
				Dashboard::class,
			])
			->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
			->widgets([
				AccountWidget::class,
				FilamentInfoWidget::class,
			])
			->middleware([
				EncryptCookies::class,
				AddQueuedCookiesToResponse::class,
				StartSession::class,
				AuthenticateSession::class,
				ShareErrorsFromSession::class,
				PreventRequestForgery::class,
				SubstituteBindings::class,
				DisableBladeIconComponents::class,
				DispatchServingFilamentEvent::class,
			])
			->authMiddleware([
				Authenticate::class,
			]);
	}
}
