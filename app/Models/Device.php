<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'name',
        'session_id',
        'phone_number',
        'description',
        'status',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(WaMessage::class);
    }

    public function isAuthenticated(): bool
    {
        return $this->status === 'AUTHENTICATED';
    }
}
