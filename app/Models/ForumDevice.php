<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ForumDevice extends Model
{
    protected $fillable = [
        'display_name',
        'ip_address',
        'mac_address',
        'device_token',
        'user_agent_hash',
        'last_seen_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ForumMessage::class);
    }
}
