<?php
namespace Modules\Booking\Domain\Repositories;

use Modules\Booking\Domain\Entities\Reservation;

interface ReservationRepositoryInterface
{
    public function save(Reservation $reservation): void;
}