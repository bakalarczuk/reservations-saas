<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_blocked',
        'restaurant_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    /**
     * Restauracja, której user jest właścicielem.
     */
    public function restaurant()
    {
        return $this->hasOne(Restaurant::class);
    }

    /**
     * Restauracja, w której user pracuje jako staff.
     */
    public function worksAtRestaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    /**
     * Zwraca restaurację – własna lub ta, w której pracuje.
     */
    public function currentRestaurant(): ?Restaurant
    {
        return $this->restaurant ?? $this->worksAtRestaurant;
    }

    public function permissionOverrides()
    {
        return $this->hasMany(PermissionOverride::class);
    }

    public function deniedPermissions(): array
    {
        return $this->permissionOverrides()->where('denied', true)->pluck('permission')->toArray();
    }

    /**
     * Sprawdza permission z uwzględnieniem overrides.
     */
    public function hasEffectivePermission(string $permission): bool
    {
        if (in_array($permission, $this->deniedPermissions())) {
            return false;
        }

        return $this->hasPermissionTo($permission);
    }
}
