<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingApproval extends Model
{
    protected $fillable = [
        'booking_id',
        'approver_id',
        'approval_level',
        'status',
        'notes',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(VehicleBooking::class, 'booking_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'amber',
            'approved' => 'emerald',
            'rejected' => 'red',
            default => 'gray',
        };
    }

    public function canBeReviewed(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        // Level 1 can always be reviewed
        if ($this->approval_level === 1) {
            return true;
        }

        // Use already-loaded relation to prevent N+1 queries
        // Falls back to query only if relation isn't eager-loaded
        $approvals = $this->booking->relationLoaded('approvals')
            ? $this->booking->approvals
            : $this->booking->approvals()->get();

        $previousApprovals = $approvals->where('approval_level', '<', $this->approval_level);

        return $previousApprovals->every(fn ($approval) => $approval->status === 'approved');
    }
}
