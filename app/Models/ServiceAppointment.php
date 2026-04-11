<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'service_type',
        'subject',
        'appointment_date',
        'appointment_time',
        'status',
        'notes',
        'documents',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'documents' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
