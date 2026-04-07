<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'name',
        'email',
        'phone',
        'visit_count',
        'no_show_count',
        'last_visit_at',
        'average_party_size',
        'tags',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_count' => 'integer',
            'no_show_count' => 'integer',
            'last_visit_at' => 'datetime',
            'average_party_size' => 'decimal:1',
            'tags' => 'array',
        ];
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function isVip(): bool
    {
        return in_array('vip', $this->tags ?? []);
    }

    public function isBlacklisted(): bool
    {
        return in_array('blacklist', $this->tags ?? []);
    }
}
