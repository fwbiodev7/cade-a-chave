<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_number',
        'label',
        'start_time',
        'end_time',
        'shift',
        'is_active',
    ];

    protected $casts = [
        'period_number' => 'integer',
        'is_active' => 'boolean',
    ];

    public function reservations(): BelongsToMany
    {
        return $this->belongsToMany(Reservation::class, 'reservation_time_slot');
    }
}
