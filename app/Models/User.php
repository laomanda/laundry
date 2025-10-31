<?php

namespace App\Models;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'outlet_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function casts(): array {
        return [
            'password' => 'hashed',
        ];
    }

    public function outlet(): BelongsTo {
        return $this -> belongsTo(Outlet::class);
    }

    public function transactions(): HasMany {
        return $this -> hasMany(Transaction::class);
    }
}
