<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'cadastral_reference',
        'address',
    ];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
