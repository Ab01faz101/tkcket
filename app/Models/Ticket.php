<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'file',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Ticket Owner
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Ticket Messages
    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }
}
