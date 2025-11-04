<?php
namespace Modules\Booking\Domain\ValueObjects;

final class ReservationId
{
    private function __construct(private string $value) {}
    
    public static function generate(): self
    {
        return new self((string) \Illuminate\Support\Str::uuid());
    }
    
    public static function fromString(string $id): self
    {
        return new self($id);
    }
    
    public function value(): string
    {
        return $this->value;
    }
}