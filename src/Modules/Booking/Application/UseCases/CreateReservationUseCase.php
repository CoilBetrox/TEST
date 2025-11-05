<?php
namespace Modules\Booking\Application\UseCases;

use Modules\Booking\Application\Commands\CreateReservationCommand;
use Modules\Booking\Domain\Repositories\ReservationRepositoryInterface;
use Modules\Booking\Domain\Services\PricingServiceInterface;
use Modules\Booking\Domain\Entities\Reservation;
use Modules\Booking\Domain\ValueObjects\{ReservationId, ReservationPeriod};
use Modules\Shared\Domain\ValueObjects\{SpaceId, UserId, Money};

class CreateReservationUseCase
{
    public function __construct(
        private ReservationRepositoryInterface $repository,
        private PricingServiceInterface $pricingService
    ) {}
    
    public function execute(CreateReservationCommand $command): array
    {
        // Validar que no hay reservas superpuestas
        if ($this->repository->hasOverlappingReservation(
            $command->spaceId,
            $command->startTime,
            $command->endTime
        )) {
            throw new \DomainException('Space is not available for the selected period');
        }
        
        $period = ReservationPeriod::create($command->startTime, $command->endTime);
        $totalPrice = $this->pricingService->calculatePrice(
            SpaceId::fromString($command->spaceId),
            $period
        );
        
        $reservation = Reservation::create(
            ReservationId::generate(),
            SpaceId::fromString($command->spaceId),
            UserId::fromString($command->userId),
            $period,
            $totalPrice
        );
        
        $this->repository->save($reservation);
        
        return [
            'id' => $reservation->id()->value(),
            'total_price' => $reservation->totalPrice()->amount(),
            'status' => $reservation->status()->value(),
        ];
    }
}