<?php
namespace Modules\Shared\Domain\ValueObjects;

final class SpaceId
{
    private function __construct(private string $value) {}
    
    public static function fromString(string $id): self
    {
        return new self($id);
    }
    
    public function value(): string
    {
        return $this->value;
    }
}