<?php
namespace Modules\Booking\Domain\ValueObjects;

use DateTimeImmutable;

class ReservationPeriod
{
    public DateTimeImmutable $startTime;
    public DateTimeImmutable $endTime;
    
    public function __construct(DateTimeImmutable $startTime, DateTimeImmutable $endTime)
    {
        if ($endTime <= $startTime) {
            throw new \InvalidArgumentException('End time must be after start time');
        }
        
        $this->startTime = $startTime;
        $this->endTime = $endTime;
    }
    
    public function extend(int $hours): void
    {
        $this->endTime = $this->endTime->modify("+{$hours} hours");
    }
    
    public function getDurationInHours(): float
    {
        return ($this->endTime->getTimestamp() - $this->startTime->getTimestamp()) / 3600;
    }
}