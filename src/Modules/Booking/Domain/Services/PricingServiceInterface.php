<?php
namespace Modules\Booking\Domain\Services;

use Modules\Booking\Domain\ValueObjects\ReservationPeriod;
use Modules\Shared\Domain\ValueObjects\{SpaceId, Money};

interface PricingServiceInterface
{
    public function calculatePrice(SpaceId $spaceId, ReservationPeriod $period): Money;
}