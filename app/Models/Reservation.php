<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'date',
        'status',
        'picked_up_at',
        'returned_at',
        'purpose',
        'admin_notes',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'picked_up_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function timeSlots(): BelongsToMany
    {
        return $this->belongsToMany(TimeSlot::class, 'reservation_time_slot')
                    ->orderBy('period_number');
    }

    /**
     * Check if the reservation key was picked up and is currently past the last time slot end time.
     */
    public function isOverdue(): bool
    {
        if ($this->status !== 'in_use') {
            return false;
        }

        $today = Carbon::today()->format('Y-m-d');
        $reservationDate = Carbon::parse($this->date)->format('Y-m-d');

        if ($reservationDate < $today) {
            return true;
        }

        if ($reservationDate === $today) {
            $lastSlot = $this->timeSlots->sortByDesc('period_number')->first();
            if ($lastSlot) {
                $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $today . ' ' . $lastSlot->end_time);
                return Carbon::now()->greaterThan($endTime);
            }
        }

        return false;
    }
}
