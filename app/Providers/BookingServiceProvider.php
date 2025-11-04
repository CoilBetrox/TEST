<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Infrastructure\Repositories\EloquentReservationRepository;

class BookingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Binding de repositorio
        $this->app->bind(
            ReservationRepositoryInterface::class,
            EloquentReservationRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Puedes agregar event listeners aquí
    }
}