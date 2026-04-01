<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleBooking extends Model
{
    protected $fillable = [
        'booking_number',
        'user_id',
        'vehicle_id',
        'driver_id',
        'purpose',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(BookingApproval::class, 'booking_id')->orderBy('approval_level');
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(VehicleUsageLog::class, 'booking_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'amber',
            'approved' => 'emerald',
            'rejected' => 'red',
            'completed' => 'blue',
            default => 'gray',
        };
    }

    public static function generateBookingNumber(): string
    {
        $prefix = 'BK';
        $date = now()->format('Ymd');
        $lastBooking = static::where('booking_number', 'like', "{$prefix}{$date}%")
            ->orderBy('booking_number', 'desc')
            ->first();

        if ($lastBooking) {
            $lastNumber = (int) substr($lastBooking->booking_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getCurrentApprovalLevel(): int
    {
        $lastApproved = $this->approvals()
            ->where('status', 'approved')
            ->orderBy('approval_level', 'desc')
            ->first();

        return $lastApproved ? $lastApproved->approval_level + 1 : 1;
    }

    public function isFullyApproved(): bool
    {
        // Use loaded relation to prevent N+1 when called after eager loading
        if ($this->relationLoaded('approvals')) {
            return $this->approvals->every(fn ($a) => $a->status === 'approved');
        }

        return $this->approvals()->where('status', '!=', 'approved')->doesntExist();
    }
}
