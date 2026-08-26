<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReservationController extends Controller
{
    /**
     * Display the general reservation matrix (Rooms x TimeSlots) for a given date.
     */
    public function index(Request $request): Response
    {
        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));

        // Validate date format
        try {
            $parsedDate = Carbon::parse($selectedDate);
        } catch (\Exception $e) {
            $parsedDate = Carbon::today();
            $selectedDate = $parsedDate->format('Y-m-d');
        }

        $rooms = Room::where('is_active', true)->orderBy('number')->get();
        $timeSlots = TimeSlot::where('is_active', true)->orderBy('period_number')->get();

        // Get reservations for the selected date
        $reservations = Reservation::with(['user', 'timeSlots', 'room'])
            ->where('date', $selectedDate)
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->get();

        // Build the matrix grid: [roomId][timeSlotId] => reservation details
        $matrix = [];
        foreach ($rooms as $room) {
            $matrix[$room->id] = [];
            foreach ($timeSlots as $slot) {
                $matrix[$room->id][$slot->id] = null;
            }
        }

        foreach ($reservations as $res) {
            foreach ($res->timeSlots as $slot) {
                $matrix[$res->room_id][$slot->id] = [
                    'id' => $res->id,
                    'user_id' => $res->user_id,
                    'teacher_name' => $res->user->name,
                    'status' => $res->status,
                    'purpose' => $res->purpose,
                    'picked_up_at' => $res->picked_up_at ? Carbon::parse($res->picked_up_at)->format('H:i') : null,
                    'returned_at' => $res->returned_at ? Carbon::parse($res->returned_at)->format('H:i') : null,
                    'is_current_user' => $request->user() && $request->user()->id === $res->user_id,
                ];
            }
        }

        return Inertia::render('Reservations/ScheduleGrid', [
            'selectedDate' => $selectedDate,
            'formattedDate' => $parsedDate->locale('pt_BR')->translatedFormat('l, d \d\e F \d\e Y'),
            'isToday' => $parsedDate->isToday(),
            'isPast' => $parsedDate->isPast() && !$parsedDate->isToday(),
            'rooms' => $rooms,
            'timeSlots' => $timeSlots,
            'matrix' => $matrix,
            'reservationsList' => $reservations,
        ]);
    }

    /**
     * Display list of current user's reservations.
     */
    public function myReservations(Request $request): Response
    {
        $user = $request->user();
        $statusFilter = $request->input('status', 'all');

        $query = Reservation::with(['room', 'timeSlots'])
            ->where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $reservations = $query->paginate(15)->withQueryString();

        return Inertia::render('Reservations/MyReservations', [
            'reservations' => $reservations,
            'statusFilter' => $statusFilter,
            'rooms' => Room::where('is_active', true)->orderBy('number')->get(),
            'timeSlots' => TimeSlot::where('is_active', true)->orderBy('period_number')->get(),
        ]);
    }

    /**
     * Store a new reservation.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date|after_or_equal:today',
            'time_slot_ids' => 'required|array|min:1',
            'time_slot_ids.*' => 'exists:time_slots,id',
            'purpose' => 'nullable|string|max:255',
        ], [
            'room_id.required' => 'Por favor, selecione uma sala / chave.',
            'date.required' => 'A data da reserva é obrigatória.',
            'date.after_or_equal' => 'A data da reserva não pode ser no passado.',
            'time_slot_ids.required' => 'Selecione pelo menos um horário de aula.',
            'time_slot_ids.min' => 'Selecione pelo menos um horário de aula.',
        ]);

        $roomId = $validated['room_id'];
        $date = $validated['date'];
        $slotIds = $validated['time_slot_ids'];

        // 1. Conflict Detection: Check if any slot is already booked for this room on this date
        $conflicts = Reservation::where('room_id', $roomId)
            ->where('date', $date)
            ->whereNotIn('status', ['rejected', 'cancelled', 'returned'])
            ->whereHas('timeSlots', function ($query) use ($slotIds) {
                $query->whereIn('time_slots.id', $slotIds);
            })
            ->with(['user', 'timeSlots'])
            ->get();

        if ($conflicts->isNotEmpty()) {
            $conflictDetails = $conflicts->map(function ($c) {
                $slots = $c->timeSlots->pluck('period_number')->map(fn($p) => $p . 'º')->implode(',');
                return "Prof. {$c->user->name} ({$slots} horário)";
            })->implode('; ');

            return back()->with('error', "Conflito de reserva! Esta chave já está reservada para este horário por: {$conflictDetails}.");
        }

        // 2. Create the reservation
        DB::transaction(function () use ($request, $roomId, $date, $slotIds, $validated) {
            $user = $request->user();
            // If admin is booking, automatically mark as approved
            $initialStatus = $user->isAdmin() ? 'approved' : 'pending';

            $reservation = Reservation::create([
                'user_id' => $user->id,
                'room_id' => $roomId,
                'date' => $date,
                'status' => $initialStatus,
                'purpose' => $validated['purpose'] ?? null,
            ]);

            $reservation->timeSlots()->sync($slotIds);
        });

        return back()->with('success', 'Solicitação de reserva enviada com sucesso! Aguarde a aprovação da coordenação.');
    }

    /**
     * Cancel an existing reservation.
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);
        $user = $request->user();

        // Only owner or admin can cancel
        if ($reservation->user_id !== $user->id && !$user->isAdmin()) {
            return back()->with('error', 'Você não tem permissão para cancelar esta reserva.');
        }

        // Cannot cancel if key is already physically in use or completed
        if ($reservation->status === 'in_use') {
            return back()->with('error', 'Não é possível cancelar uma reserva com a chave já em uso. Devolva a chave na portaria.');
        }

        if (in_array($reservation->status, ['returned', 'cancelled', 'rejected'])) {
            return back()->with('error', 'Esta reserva já foi finalizada ou cancelada.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reserva cancelada com sucesso.');
    }
}
