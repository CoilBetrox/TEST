<?php
namespace Modules\Booking\Infrastructure\Repositories;

use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Domain\Entities\Reservation;
use Modules\Booking\Domain\ValueObjects\{ReservationId, ReservationPeriod, ReservationStatus};
use Modules\Shared\Domain\ValueObjects\{SpaceId, UserId, Money};
use Modules\Booking\Infrastructure\Models\ReservationModel;

class EloquentReservationRepository implements ReservationRepositoryInterface
{
    public function save(Reservation $reservation): void
    {
        ReservationModel::updateOrCreate(
            ['id' => $reservation->id()->value()],
            [
                'space_id' => $reservation->spaceId()->value(),
                'user_id' => $reservation->userId()->value(),
                'start_time' => $reservation->period()->start(),
                'end_time' => $reservation->period()->end(),
                'total_price' => $reservation->totalPrice()->amount(),
                'status' => $reservation->status()->value(),
            ]
        );
    }
    
    public function findById(ReservationId $id): ?Reservation
    {
        $model = ReservationModel::with('space')->find($id->value());
        
        if (!$model) {
            return null;
        }
        
        return $this->toEntity($model);
    }
    
    public function findByUserId(UserId $userId): array
    {
        return ReservationModel::with('space')
            ->where('user_id', $userId->value())
            ->get()
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }
    
    public function delete(ReservationId $id): void
    {
        ReservationModel::destroy($id->value());
    }
    
    public function hasOverlappingReservation(string $spaceId, \DateTimeImmutable $start, \DateTimeImmutable $end): bool
    {
        return ReservationModel::overlapping($spaceId, $start, $end)->exists();
    }
    
    private function toEntity(ReservationModel $model): Reservation
    {
        $period = ReservationPeriod::create(
            \DateTimeImmutable::createFromInterface($model->start_time),
            \DateTimeImmutable::createFromInterface($model->end_time)
        );
        
        $status = match($model->status) {
            'pending' => ReservationStatus::pending(),
            'confirmed' => ReservationStatus::confirmed(),
            'cancelled' => ReservationStatus::cancelled(),
            'completed' => ReservationStatus::completed(),
            default => throw new \InvalidArgumentException("Invalid status: {$model->status}")
        };
        
        $reservation = new Reservation(
            ReservationId::fromString($model->id),
            SpaceId::fromString($model->space_id),
            UserId::fromString($model->user_id),
            $period,
            Money::from((float) $model->total_price),
            $status
        );
        
        return $reservation;
    }
}