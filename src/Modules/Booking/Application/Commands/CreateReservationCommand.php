<?php
namespace Modules\Booking\Application\Commands;

use DateTimeImmutable;

final class CreateReservationCommand
{
    public function __construct(
        public readonly string $spaceId,
        public readonly string $userId,
        public readonly DateTimeImmutable $startTime,
        public readonly DateTimeImmutable $endTime
    ) {}
}