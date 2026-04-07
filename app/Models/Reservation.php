<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'table_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'party_size',
        'starts_at',
        'ends_at',
        'status',
        'source',
        'notes',
        'internal_notes',
        'guest_id',
        'cancellation_token',
        'reminder_sent_at',
        'reconfirmation_sent_at',
        'reconfirmed_at',
        'reconfirmation_token',
    ];

    protected function casts(): array
    {
        return [
            'party_size' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'reconfirmation_sent_at' => 'datetime',
            'reconfirmed_at' => 'datetime',
        ];
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isNoShow(): bool
    {
        return $this->status === 'no_show';
    }

    public function isSeated(): bool
    {
        return $this->status === 'seated';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
