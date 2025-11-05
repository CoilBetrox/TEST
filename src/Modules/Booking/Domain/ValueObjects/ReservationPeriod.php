<?php
namespace Modules\Booking\Domain\ValueObjects;

use DateTimeImmutable;

class ReservationPeriod
{
    private function __construct(
        private DateTimeImmutable $start,
        private DateTimeImmutable $end
    ) {
        $this->validate($start, $end);
    }
    
    public static function create(DateTimeImmutable $start, DateTimeImmutable $end): self
    {
        return new self($start, $end);
    }
    
    private function validate(DateTimeImmutable $start, DateTimeImmutable $end): void
    {
        if ($end <= $start) {
            throw new \InvalidArgumentException('End time must be after start time');
        }
        
        if ($start < new DateTimeImmutable()) {
            throw new \InvalidArgumentException('Start time cannot be in the past');
        }
        
        $maxDuration = 24 * 7; // 1 semana máxima
        if (($end->getTimestamp() - $start->getTimestamp()) > ($maxDuration * 3600)) {
            throw new \InvalidArgumentException('Reservation cannot exceed 1 week');
        }
    }
    
    public function extend(int $hours): self
    {
        $newEnd = $this->end->modify("+{$hours} hours");
        return new self($this->start, $newEnd);
    }
    
    public function start(): DateTimeImmutable { return $this->start; }
    public function end(): DateTimeImmutable { return $this->end; }
    
    public function getDurationInHours(): float
    {
        return ($this->end->getTimestamp() - $this->start->getTimestamp()) / 3600;
    }
    
    public function equals(self $other): bool
    {
        return $this->start == $other->start && $this->end == $other->end;
    }
}