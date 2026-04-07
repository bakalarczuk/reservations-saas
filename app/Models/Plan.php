<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'max_tables',
        'max_reservations_per_month',
        'white_label_enabled',
        'guest_crm_enabled',
        'reconfirmation_enabled',
        'google_integration_enabled',
        'max_staff_members',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_monthly' => 'integer',
            'price_yearly' => 'integer',
            'max_tables' => 'integer',
            'max_reservations_per_month' => 'integer',
            'white_label_enabled' => 'boolean',
            'guest_crm_enabled' => 'boolean',
            'reconfirmation_enabled' => 'boolean',
            'google_integration_enabled' => 'boolean',
            'max_staff_members' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function formattedPrice(): string
    {
        if ($this->price_monthly === 0) {
            return 'Za darmo';
        }
        return number_format($this->price_monthly / 100, 2, ',', ' ') . ' PLN/mies.';
    }
}
