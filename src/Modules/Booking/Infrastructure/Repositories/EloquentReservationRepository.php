<?php
namespace Modules\Booking\Infrastructure\Repositories;

use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Domain\Entities\Reservation;
use Modules\Booking\Infrastructure\Models\ReservationModel;

class EloquentReservationRepository implements ReservationRepositoryInterface
{
    public function save(Reservation $reservation): void
    {
        ReservationModel::create([
            'id' => $reservation->id()->value(),
            'space_id' => $reservation->spaceId()->value(),
            'user_id' => $reservation->userId()->value(),
            'start_time' => $reservation->period()->startTime,
            'end_time' => $reservation->period()->endTime,
            'total_price' => $reservation->totalPrice()->amount(),
            'status' => $reservation->status()->value,
        ]);
    }
}