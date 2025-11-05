<?php
namespace Modules\Booking\Application\Commands;

use DateTimeImmutable;
use Ramsey\Uuid\Uuid;

final class CreateReservationCommand
{
    public function __construct(
        public readonly string $spaceId,
        public readonly string $userId,
        public readonly DateTimeImmutable $startTime,
        public readonly DateTimeImmutable $endTime
    ) {
        if (!Uuid::isValid($spaceId)) {
            throw new \InvalidArgumentException('Invalid space ID format');
        }
        
        if (!Uuid::isValid($userId)) {
            throw new \InvalidArgumentException('Invalid user ID format');
        }
        
        if ($startTime < new DateTimeImmutable()) {
            throw new \InvalidArgumentException('Start time cannot be in the past');
        }
        
        if ($endTime <= $startTime) {
            throw new \InvalidArgumentException('End time must be after start time');
        }
    }
    
    public static function create(
        string $spaceId,
        string $userId,
        DateTimeImmutable $startTime,
        DateTimeImmutable $endTime
    ): self {
        if (!Uuid::isValid($spaceId)) {
            throw new \InvalidArgumentException('Invalid space ID format');
        }
        
        if (!Uuid::isValid($userId)) {
            throw new \InvalidArgumentException('Invalid user ID format');
        }
        
        if ($startTime < new DateTimeImmutable()) {
            throw new \InvalidArgumentException('Start time cannot be in the past');
        }
        
        if ($endTime <= $startTime) {
            throw new \InvalidArgumentException('End time must be after start time');
        }
        
        return new self($spaceId, $userId, $startTime, $endTime);
    }
    
    public static function fromArray(array $data): self
    {
        return self::create(
            $data['space_id'],
            $data['user_id'],
            new DateTimeImmutable($data['start_time']),
            new DateTimeImmutable($data['end_time'])
        );
    }
}