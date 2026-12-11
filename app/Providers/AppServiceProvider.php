<?php

namespace App\Providers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Scope the pending-booking badge query to layouts.app so API/error views skip it.
        View::composer('layouts.app', function ($view): void {
            $pendingCount = 0;

            if (Auth::check() && Auth::user()->isAdmin()) {
                $pendingCount = Booking::query()
                    ->where('status', BookingStatus::Pending->value)
                    ->count();
            }

            $view->with('adminPendingCount', $pendingCount);
        });
    }
}
