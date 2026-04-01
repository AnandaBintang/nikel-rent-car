<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'registration_number',
        'brand',
        'model',
        'type',
        'ownership',
        'rental_company',
        'region_id',
        'status',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(VehicleBooking::class);
    }

    public function fuelLogs(): HasMany
    {
        return $this->hasMany(FuelLog::class);
    }

    public function serviceSchedules(): HasMany
    {
        return $this->hasMany(ServiceSchedule::class);
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(VehicleUsageLog::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'passenger' => 'Angkutan Orang',
            'cargo' => 'Angkutan Barang',
            default => $this->type,
        };
    }

    public function getOwnershipLabelAttribute(): string
    {
        return match ($this->ownership) {
            'company' => 'Milik Perusahaan',
            'rental' => 'Sewa',
            default => $this->ownership,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'available' => 'Tersedia',
            'in_use' => 'Digunakan',
            'maintenance' => 'Maintenance',
            default => $this->status,
        };
    }
}
