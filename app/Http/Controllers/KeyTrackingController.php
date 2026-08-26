<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KeyTrackingController extends Controller
{
    /**
     * Display the real-time physical key tracking view ("Onde está a Chave Agora?").
     */
    public function index(Request $request): Response
    {
        $data = $this->getRealTimeKeyStatus();

        return Inertia::render('KeyTracker/Index', [
            'roomsData' => $data['rooms'],
            'stats' => $data['stats'],
            'currentTime' => Carbon::now()->format('H:i:s'),
            'currentDateFormatted' => Carbon::now()->locale('pt_BR')->translatedFormat('l, d \d\e F \d\e Y'),
        ]);
    }

    /**
     * API endpoint for live refresh / PWA polling.
     */
    public function liveStatus(): JsonResponse
    {
        $data = $this->getRealTimeKeyStatus();
        return response()->json([
            'rooms' => $data['rooms'],
            'stats' => $data['stats'],
            'server_time' => Carbon::now()->format('H:i:s'),
        ]);
    }

    /**
     * Compute the real-time status of all 12 keys.
     */
    private function getRealTimeKeyStatus(): array
    {
        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();
        $currentTimeStr = $now->format('H:i:s');

        $rooms = Room::where('is_active', true)->orderBy('number')->get();
        $timeSlots = TimeSlot::where('is_active', true)->orderBy('period_number')->get();

        // Get all reservations for today
        $todayReservations = Reservation::with(['user', 'timeSlots', 'room'])
            ->where('date', $today)
            ->whereIn('status', ['in_use', 'approved', 'pending', 'returned'])
            ->orderBy('id')
            ->get();

        $roomsResult = [];
        $countInUse = 0;
        $countAvailable = 0;
        $countOverdue = 0;
        $countPending = 0;

        foreach ($rooms as $room) {
            $roomReservations = $todayReservations->where('room_id', $room->id);

            // 1. Check if there's an active in_use reservation (physical key is with teacher)
            $activeInUse = $roomReservations->firstWhere('status', 'in_use');

            // 2. Check upcoming approved reservations today
            $upcomingApproved = $roomReservations
                ->filter(fn($r) => $r->status === 'approved')
                ->sortBy(fn($r) => $r->timeSlots->min('start_time'))
                ->first();

            // 3. Check pending requests
            $pendingRequest = $roomReservations
                ->filter(fn($r) => $r->status === 'pending')
                ->first();

            $status = 'available';
            $holder = null;
            $isOverdue = false;
            $overdueMinutes = 0;
            $activeReservation = null;

            if ($activeInUse) {
                $status = 'in_use';
                $countInUse++;
                $activeReservation = $activeInUse;

                // Check overdue
                $lastSlot = $activeInUse->timeSlots->sortByDesc('period_number')->first();
                if ($lastSlot) {
                    $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $today . ' ' . $lastSlot->end_time);
                    if ($now->greaterThan($endTime)) {
                        $isOverdue = true;
                        $overdueMinutes = (int) $now->diffInMinutes($endTime);
                        $countOverdue++;
                    }
                }

                $slotLabels = $activeInUse->timeSlots->pluck('period_number')->map(fn($p) => $p . 'º')->implode(' e ') . ' horário(s)';

                $holder = [
                    'user_id' => $activeInUse->user->id,
                    'name' => $activeInUse->user->name,
                    'email' => $activeInUse->user->email,
                    'phone' => $activeInUse->user->phone ?? 'Não informado',
                    'picked_up_at_formatted' => $activeInUse->picked_up_at ? Carbon::parse($activeInUse->picked_up_at)->format('H:i') : null,
                    'slots_summary' => $slotLabels,
                    'time_range' => ($activeInUse->timeSlots->first()?->start_time ? substr($activeInUse->timeSlots->first()->start_time, 0, 5) : '') . ' - ' . ($activeInUse->timeSlots->last()?->end_time ? substr($activeInUse->timeSlots->last()->end_time, 0, 5) : ''),
                    'purpose' => $activeInUse->purpose,
                    'reservation_id' => $activeInUse->id,
                ];
            } elseif ($upcomingApproved) {
                $status = 'approved_upcoming';
                $slotLabels = $upcomingApproved->timeSlots->pluck('period_number')->map(fn($p) => $p . 'º')->implode(' e ') . ' horário(s)';
                $holder = [
                    'user_id' => $upcomingApproved->user->id,
                    'name' => $upcomingApproved->user->name,
                    'phone' => $upcomingApproved->user->phone,
                    'slots_summary' => $slotLabels,
                    'time_range' => substr($upcomingApproved->timeSlots->first()->start_time, 0, 5) . ' - ' . substr($upcomingApproved->timeSlots->last()->end_time, 0, 5),
                    'purpose' => $upcomingApproved->purpose,
                    'reservation_id' => $upcomingApproved->id,
                ];
                $countAvailable++;
            } else {
                $status = 'available';
                $countAvailable++;
            }

            if ($pendingRequest) {
                $countPending++;
            }

            $roomsResult[] = [
                'id' => $room->id,
                'number' => $room->number,
                'name' => $room->name,
                'description' => $room->description,
                'projector_model' => $room->projector_model,
                'status' => $status,
                'is_overdue' => $isOverdue,
                'overdue_minutes' => $overdueMinutes,
                'holder' => $holder,
                'has_pending' => (bool)$pendingRequest,
                'today_reservations_count' => $roomReservations->count(),
            ];
        }

        return [
            'rooms' => $roomsResult,
            'stats' => [
                'total_keys' => $rooms->count(),
                'in_use' => $countInUse,
                'available' => $countAvailable,
                'overdue' => $countOverdue,
                'pending' => $countPending,
            ],
        ];
    }
}
