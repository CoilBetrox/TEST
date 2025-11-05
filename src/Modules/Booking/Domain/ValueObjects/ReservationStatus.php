<?php
namespace Modules\Booking\Domain\ValueObjects;

class ReservationStatus
{
    private function __construct(
        private string $value,
        private string $displayName,
        private bool $isCancellable
    ) {}
    
    public static function pending(): self
    {
        return new self('pending', 'Pending Review', true);
    }
    
    public static function confirmed(): self
    {
        return new self('confirmed', 'Confirmed', true);
    }
    
    public static function cancelled(): self
    {
        return new self('cancelled', 'Cancelled', false);
    }
    
    public static function completed(): self
    {
        return new self('completed', 'Completed', false);
    }
    
    public function isCancellable(): bool
    {
        return $this->isCancellable;
    }
    
    public function value(): string
    {
        return $this->value;
    }
    
    public function displayName(): string
    {
        return $this->displayName;
    }
    
    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
    
    public function canTransitionTo(self $newStatus): bool
    {
        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            'cancelled' => [],
            'completed' => []
        ];
        
        return in_array($newStatus->value, $validTransitions[$this->value] ?? []);
    }
}