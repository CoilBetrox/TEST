<?php
namespace Modules\Booking\Application\UseCases;

use Modules\Booking\Application\Commands\CreateReservationCommand;
use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Domain\Entities\Reservation;
use Modules\Booking\Domain\ValueObjects\{ReservationId, ReservationPeriod};
use Modules\Shared\Domain\ValueObjects\{SpaceId, UserId, Money};

class CreateReservationUseCase
{
    public function __construct(
        private ReservationRepositoryInterface $repository
    ) {}
    
    public function execute(CreateReservationCommand $command): array
    {
        $period = new ReservationPeriod($command->startTime, $command->endTime);
        
        $reservation = Reservation::create(
            ReservationId::generate(),
            SpaceId::fromString($command->spaceId),
            UserId::fromString($command->userId),
            $period,
            Money::from(100.0)
        );
        
        $this->repository->save($reservation);
        
        return [
            'id' => $reservation->id()->value(),
            'total_price' => $reservation->totalPrice()->amount(),
        ];
    }
}