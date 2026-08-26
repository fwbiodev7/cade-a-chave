<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminReservationController extends Controller
{
    /**
     * Display the Admin Control Panel / Portaria Management.
     */
    public function index(Request $request): Response
    {
        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();

        // 1. Today's active key movements
        $todayReservations = Reservation::with(['user', 'room', 'timeSlots'])
            ->where('date', $today)
            ->orderBy('status')
            ->orderBy('id', 'desc')
            ->get();

        // Map overdue flag
        $todayReservations->each(function ($res) use ($now, $today) {
            $res->is_overdue = $res->isOverdue();
            if ($res->is_overdue) {
                $lastSlot = $res->timeSlots->sortByDesc('period_number')->first();
                if ($lastSlot) {
                    $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $today . ' ' . $lastSlot->end_time);
                    $res->overdue_minutes = (int) $now->diffInMinutes($endTime);
                }
            }
        });

        // 2. All pending requests (today and upcoming)
        $pendingRequests = Reservation::with(['user', 'room', 'timeSlots'])
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        // 3. Teachers and Rooms for quick walk-in registration
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $rooms = Room::where('is_active', true)->orderBy('number')->get();
        $timeSlots = TimeSlot::where('is_active', true)->orderBy('period_number')->get();

        // 4. Statistics for top cards
        $stats = [
            'pending_count' => $pendingRequests->count(),
            'in_use_count' => $todayReservations->where('status', 'in_use')->count(),
            'approved_count' => $todayReservations->where('status', 'approved')->count(),
            'returned_count' => $todayReservations->where('status', 'returned')->count(),
            'overdue_count' => $todayReservations->where('is_overdue', true)->count(),
        ];

        return Inertia::render('Admin/ControlPanel', [
            'todayReservations' => $todayReservations,
            'pendingRequests' => $pendingRequests,
            'teachers' => $teachers,
            'rooms' => $rooms,
            'timeSlots' => $timeSlots,
            'stats' => $stats,
            'serverTime' => Carbon::now()->format('H:i:s'),
            'todayFormatted' => Carbon::now()->locale('pt_BR')->translatedFormat('l, d \d\e F \d\e Y'),
        ]);
    }

    /**
     * 1-Click Action: Approve a pending reservation.
     */
    public function approve(int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Apenas reservas pendentes podem ser aprovadas.');
        }

        $reservation->update(['status' => 'approved']);

        return back()->with('success', "Reserva da Sala {$reservation->room->number} aprovada com sucesso para {$reservation->user->name}.");
    }

    /**
     * 1-Click Action: Reject a pending reservation.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);

        if (!in_array($reservation->status, ['pending', 'approved'])) {
            return back()->with('error', 'Esta reserva não pode ser recusada neste estágio.');
        }

        $reservation->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes', 'Recusada pela administração.'),
        ]);

        return back()->with('success', "Reserva da Sala {$reservation->room->number} foi recusada.");
    }

    /**
     * 1-Click Action: Entregar Chave / Dar Baixa de Saída.
     */
    public function pickup(int $id): RedirectResponse
    {
        $reservation = Reservation::with(['room', 'user'])->findOrFail($id);

        if (!in_array($reservation->status, ['pending', 'approved'])) {
            return back()->with('error', 'A chave só pode ser entregue para reservas pendentes ou aprovadas.');
        }

        $reservation->update([
            'status' => 'in_use',
            'picked_up_at' => Carbon::now(),
        ]);

        return back()->with('success', "🔑 Chave {$reservation->room->number} entregue para {$reservation->user->name}! Status atualizado para 'Em Uso'.");
    }

    /**
     * 1-Click Action: Receber Chave / Dar Baixa de Retorno.
     */
    public function returnKey(int $id): RedirectResponse
    {
        $reservation = Reservation::with(['room', 'user'])->findOrFail($id);

        if ($reservation->status !== 'in_use') {
            return back()->with('error', 'Apenas chaves em uso podem receber baixa de devolução.');
        }

        $reservation->update([
            'status' => 'returned',
            'returned_at' => Carbon::now(),
        ]);

        return back()->with('success', "✅ Chave {$reservation->room->number} devolvida à diretoria por {$reservation->user->name}! Chave disponível.");
    }

    /**
     * Quick direct walk-in pickup (Balcão Express).
     */
    public function quickPickup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'time_slot_ids' => 'required|array|min:1',
            'time_slot_ids.*' => 'exists:time_slots,id',
            'purpose' => 'nullable|string|max:255',
        ]);

        $today = Carbon::today()->format('Y-m-d');

        // Check conflicts
        $conflicts = Reservation::where('room_id', $validated['room_id'])
            ->where('date', $today)
            ->whereNotIn('status', ['rejected', 'cancelled', 'returned'])
            ->whereHas('timeSlots', function ($query) use ($validated) {
                $query->whereIn('time_slots.id', $validated['time_slot_ids']);
            })
            ->with(['user'])
            ->get();

        if ($conflicts->isNotEmpty()) {
            $names = $conflicts->pluck('user.name')->implode(', ');
            return back()->with('error', "Conflito: Chave já reservada para hoje por: {$names}.");
        }

        DB::transaction(function () use ($validated, $today) {
            $reservation = Reservation::create([
                'user_id' => $validated['user_id'],
                'room_id' => $validated['room_id'],
                'date' => $today,
                'status' => 'in_use',
                'picked_up_at' => Carbon::now(),
                'purpose' => $validated['purpose'] ?? 'Retirada rápida de balcão',
                'admin_notes' => 'Registrado diretamente pela portaria.',
            ]);

            $reservation->timeSlots()->sync($validated['time_slot_ids']);
        });

        $user = User::find($validated['user_id']);
        $room = Room::find($validated['room_id']);

        return back()->with('success', "🔑 Chave {$room->number} entregue com sucesso para {$user->name}!");
    }
}
