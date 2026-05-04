<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'room_id',
        'date',
        'start_time',
        'end_time',
        'purpose',
        'note',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'date'        => 'date',
        'approved_at' => 'datetime',
    ];

    public function statusBadge(): array
    {
        return match ($this->status) {
            'approved'  => ['label' => 'Disetujui',  'class' => 'bg-green-100 text-green-800'],
            'pending'   => ['label' => 'Pending',    'class' => 'bg-yellow-100 text-yellow-800'],
            'rejected'  => ['label' => 'Ditolak',   'class' => 'bg-red-100 text-red-800'],
            'cancelled' => ['label' => 'Dibatalkan','class' => 'bg-gray-100 text-gray-600'],
            default     => ['label' => ucfirst($this->status), 'class' => 'bg-gray-100 text-gray-600'],
        };
    }

    public function isPending(): bool   { return $this->status === 'pending'; }
    public function isApproved(): bool  { return $this->status === 'approved'; }
    public function isRejected(): bool  { return $this->status === 'rejected'; }
    public function isCancelled(): bool { return $this->status === 'cancelled'; }

    public function canEdit(): bool   { return $this->isPending(); }
    public function canCancel(): bool { return in_array($this->status, ['pending', 'approved']); }
    public function canDelete(): bool { return in_array($this->status, ['rejected', 'cancelled']); }

    /** Format durasi booking */
    public function duration(): string
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end   = \Carbon\Carbon::parse($this->end_time);
        $diff  = $start->diffInMinutes($end);
        $hours = intdiv($diff, 60);
        $mins  = $diff % 60;
        return $hours > 0
            ? "{$hours} jam" . ($mins > 0 ? " {$mins} menit" : "")
            : "{$mins} menit";
    }

    /* ========================================================
     * RELATIONSHIPS
     * ======================================================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /* ========================================================
     * SCOPES
     * ======================================================== */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
