<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;
use Filament\Navigation\UserMenuItem;
use App\Filament\Resources\UserResource;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 在 Filament 啟動時執行
        Filament::serving(function () {
            // 判斷使用者是否登入
            if ($user = auth()->user()) {
                // 註冊一個新的使用者選單項目
                Filament::registerUserMenuItems([
                    'account' => UserMenuItem::make()
                        ->label($user->name)
                        ->url(UserResource::getUrl('edit', ['record' => $user]))
                        ->icon('heroicon-s-user'),
                ]);
            }
        });
    }
}
