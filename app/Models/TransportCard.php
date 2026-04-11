<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'card_number',
        'holder_name',
        'card_type',
        'status',
        'balance',
        'issued_at',
        'last_recharged_at',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'issued_at' => 'datetime',
            'last_recharged_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recharges(): HasMany
    {
        return $this->hasMany(CardRecharge::class);
    }
}
