<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class TicketOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'ticket_type',
        'journey_date',
        'amount',
        'status',
        'qr_token',
        'purchased_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'journey_date' => 'date',
            'amount' => 'decimal:2',
            'purchased_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): MorphOne
    {
        return $this->morphOne(Payment::class, 'payable')->latestOfMany();
    }
}
