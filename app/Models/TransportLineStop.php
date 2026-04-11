<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportLineStop extends Model
{
    use HasFactory;

    protected $table = 'transport_line_stop';

    protected $fillable = [
        'transport_line_id',
        'transport_stop_id',
        'position',
        'estimated_minutes',
        'is_main',
    ];

    protected function casts(): array
    {
        return [
            'is_main' => 'boolean',
        ];
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(TransportLine::class, 'transport_line_id');
    }

    public function stop(): BelongsTo
    {
        return $this->belongsTo(TransportStop::class, 'transport_stop_id');
    }
}
