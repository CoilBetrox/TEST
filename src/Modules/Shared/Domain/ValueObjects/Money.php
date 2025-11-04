<?php
namespace Modules\Shared\Domain\ValueObjects;

final class Money
{
    private function __construct(private float $amount) {}
    
    public static function from(float $amount): self
    {
        return new self($amount);
    }
    
    public function amount(): float
    {
        return $this->amount;
    }
}