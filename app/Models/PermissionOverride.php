<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionOverride extends Model
{
    protected $fillable = [
        'user_id',
        'permission',
        'denied',
    ];

    protected function casts(): array
    {
        return [
            'denied' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
