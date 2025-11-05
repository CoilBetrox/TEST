<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Booking\Infrastructure\Models\{SpaceModel, ReservationModel};
use Modules\Booking\Application\Commands\CreateReservationCommand;
use Modules\Booking\Application\UseCases\CreateReservationUseCase;

class ReservationController extends Controller
{
    public function __construct(
        private CreateReservationUseCase $createReservationUseCase
    ) {}

    public function index()
    {
        $reservations = ReservationModel::with('space')->get()->map(function ($reservation) {
        return [
            'id' => $reservation->id,
            'space_name' => $reservation->space->name, //EAGER LOADING
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'total_price' => $reservation->total_price,
            'status' => $reservation->status,
        ];
    });

        return Inertia::render('Reservations/Index', [
            'reservations' => $reservations,
        ]);
    }

    public function create()
    {
        $spaces = SpaceModel::all();

        return Inertia::render('Reservations/Create', [
            'spaces' => $spaces,
        ]);
    }

    public function store(Request $request)
    {
        try {

            $userId = $request->user_id ?? \Illuminate\Support\Str::uuid()->toString();

            $command = new CreateReservationCommand(
                spaceId: $request->space_id,
                userId: $userId,
                startTime: new \DateTimeImmutable($request->start_time),
                endTime: new \DateTimeImmutable($request->end_time)
            );

            $result = $this->createReservationUseCase->execute($command);

            return redirect()->route('reservations.index')
                ->with('success', 'Reservación creada exitosamente');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}