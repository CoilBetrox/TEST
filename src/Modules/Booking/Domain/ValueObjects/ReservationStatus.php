<?php
namespace Modules\Booking\Domain\ValueObjects;

enum ReservationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
    
    public static function pending(): self { return self::PENDING; }
    public static function cancelled(): self { return self::CANCELLED; }
    
    public function isCancellable(): bool
    {
        return in_array($this, [self::PENDING, self::CONFIRMED]);
    }
}