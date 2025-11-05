<?php
namespace Modules\Shared\Domain\Events;

class DomainEventPublisher
{
    private static array $events = [];
    
    public static function publish(object $event): void
    {
        self::$events[] = $event;
        //event($event);
    }
    
    public static function getEvents(): array
    {
        return self::$events;
    }

    public static function clear(): void
    {
        self::$events = [];
    }
}