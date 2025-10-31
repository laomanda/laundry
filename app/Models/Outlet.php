<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    protected $fillable = [
        'name',
        'alamat',
        'tlp',
    ];

    public function users(): HasMany {
        return $this->hasMany(User::class);
    }

    public function packages(): HasMany {
        return $this->hasMany(Packages::class);
    }

    public function transactions(): HasMany {
        return $this->hasMany(Transaction::class);
    }
}
