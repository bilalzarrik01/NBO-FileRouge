<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'origin',
        'destination',
        'description',
        'color',
        'fare_single',
        'fare_day_pass',
        'fare_student',
        'sort_order',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'fare_single' => 'decimal:2',
            'fare_day_pass' => 'decimal:2',
            'fare_student' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function stops(): HasMany
    {
        return $this->hasMany(TransportLineStop::class);
    }
}
