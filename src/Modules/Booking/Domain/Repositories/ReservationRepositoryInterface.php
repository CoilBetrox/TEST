<?php
namespace Modules\Booking\Domain\Repositories;

use Modules\Booking\Domain\Entities\Reservation;
use Modules\Booking\Domain\ValueObjects\ReservationId;
use Modules\Shared\Domain\ValueObjects\UserId;

interface ReservationRepositoryInterface
{
    public function save(Reservation $reservation): void;
    public function findById(ReservationId $id): ?Reservation;
    public function findByUserId(UserId $userId): array;
    public function delete(ReservationId $id): void;
    public function hasOverlappingReservation(string $spaceId, \DateTimeImmutable $start, \DateTimeImmutable $end): bool;
}