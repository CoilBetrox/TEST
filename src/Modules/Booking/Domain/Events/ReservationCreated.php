<?php
namespace Modules\Booking\Domain\Events;

class ReservationCreated
{
    public function __construct(
        public readonly string $reservationId,
        public readonly string $spaceId,
        public readonly string $userId,
        public readonly float $totalPrice
    ) {}
}