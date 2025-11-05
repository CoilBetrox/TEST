<?php
namespace Modules\Booking\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Domain\Services\PricingServiceInterface;
use Modules\Booking\Infrastructure\Repositories\EloquentReservationRepository;
use Modules\Booking\Infrastructure\Services\EloquentPricingService;

class BookingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ReservationRepositoryInterface::class,
            EloquentReservationRepository::class
        );
        
        $this->app->bind(
            PricingServiceInterface::class,
            EloquentPricingService::class
        );
    }
    
    public function boot(): void
    {
        // Registrar migraciones si es necesario
    }
}