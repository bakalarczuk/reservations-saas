<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'address',
        'city',
        'phone',
        'email',
        'logo',
        'timezone',
        'reservation_duration',
        'slot_interval',
        'max_party_size',
        'is_active',
        'primary_color',
        'accent_color',
        'text_color',
        'widget_heading',
        'hide_platform_branding',
        'custom_branding_text',
        'google_place_id',
        'no_show_threshold_minutes',
        'reconfirmation_hours_before',
        'auto_blacklist_after_no_shows',
        'deposit_type',
        'deposit_amount',
    ];

    protected function casts(): array
    {
        return [
            'reservation_duration' => 'integer',
            'slot_interval' => 'integer',
            'max_party_size' => 'integer',
            'is_active' => 'boolean',
            'hide_platform_branding' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tables()
    {
        return $this->hasMany(Table::class)->orderBy('sort_order');
    }

    public function openingHours()
    {
        return $this->hasMany(OpeningHour::class)->orderBy('day_of_week');
    }

    public function blockedPeriods()
    {
        return $this->hasMany(BlockedPeriod::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class, 'restaurant_id');
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function currentPlan(): ?Plan
    {
        return $this->subscription?->plan;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
