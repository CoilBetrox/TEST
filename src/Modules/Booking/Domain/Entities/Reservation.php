<?php
namespace Modules\Booking\Domain\Entities;

use Modules\Booking\Domain\ValueObjects\{ReservationId, ReservationPeriod, ReservationStatus};
use Modules\Shared\Domain\ValueObjects\{SpaceId, UserId, Money};
use Modules\Booking\Domain\Events\ReservationCreated;
use Modules\Shared\Domain\Events\DomainEventPublisher;

class Reservation
{
    private function __construct(
        private ReservationId $id,
        private SpaceId $spaceId,
        private UserId $userId,
        private ReservationPeriod $period,
        private Money $totalPrice,
        private ReservationStatus $status
    ) {}
    
    public static function create(
        ReservationId $id,
        SpaceId $spaceId,
        UserId $userId,
        ReservationPeriod $period,
        Money $totalPrice
    ): self {
        $reservation = new self($id, $spaceId, $userId, $period, $totalPrice, ReservationStatus::pending());
        
        DomainEventPublisher::publish(
            new ReservationCreated(
                $reservation->id->value(),
                $reservation->spaceId->value(),
                $reservation->userId->value(),
                $reservation->totalPrice->amount()
            )
        );
        
        return $reservation;
    }
    
    public function cancel(): void
    {
        if (!$this->status->isCancellable()) {
            throw new \DomainException('Reservation cannot be cancelled');
        }
        
        $this->status = ReservationStatus::cancelled();
    }
    
    public function id(): ReservationId { return $this->id; }
    public function spaceId(): SpaceId { return $this->spaceId; }
    public function userId(): UserId { return $this->userId; }
    public function period(): ReservationPeriod { return $this->period; }
    public function totalPrice(): Money { return $this->totalPrice; }
    public function status(): ReservationStatus { return $this->status; }
}
