<?php
namespace Modules\Booking\Infrastructure\Services;

use Modules\Booking\Domain\Services\PricingServiceInterface;
use Modules\Booking\Domain\ValueObjects\ReservationPeriod;
use Modules\Shared\Domain\ValueObjects\{SpaceId, Money};
use Modules\Booking\Infrastructure\Models\SpaceModel;

class EloquentPricingService implements PricingServiceInterface
{
    public function calculatePrice(SpaceId $spaceId, ReservationPeriod $period): Money
    {
        $space = SpaceModel::find($spaceId->value());
        
        if (!$space) {
            throw new \InvalidArgumentException("Space not found: {$spaceId->value()}");
        }
        
        $hours = $period->getDurationInHours();
        $total = $space->price_per_hour * $hours;
        
        // Aplicar reglas de negocio (mínimo 1 hora, tarifas especiales, etc.)
        $minimumCharge = 1.0; // Mínimo 1 hora
        if ($hours < $minimumCharge) {
            $total = $space->price_per_hour * $minimumCharge;
        }
        
        return Money::from($total);
    }
}