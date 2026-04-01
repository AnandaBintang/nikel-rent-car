<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelLog extends Model
{
    protected $fillable = [
        'vehicle_id',
        'log_date',
        'amount_liters',
        'cost',
        'odometer_km',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'amount_liters' => 'decimal:2',
            'cost' => 'decimal:2',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
