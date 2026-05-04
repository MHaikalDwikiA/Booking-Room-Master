<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'floor',
        'capacity',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    /* ========================================================
     * HELPERS
     * ======================================================== */

    /** URL gambar (pakai placeholder jika kosong) */
    public function imageUrl(): string
    {
        return $this->image
            ? Storage::url($this->image)
            : 'https://placehold.co/400x300?text=No+Image';
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /** Label dan warna status */
    public function statusBadge(): array
    {
        return match ($this->status) {
            'available'   => ['label' => 'Tersedia',   'bg' => '#E6F4EA', 'color' => '#137333'],
            'used'        => ['label' => 'Digunakan',  'bg' => '#FCE8E6', 'color' => '#C5221F'],
            'maintenance' => ['label' => 'Maintenance','bg' => '#FEF7E0', 'color' => '#E37400'],
            default       => ['label' => ucfirst($this->status), 'bg' => '#F1F3F4', 'color' => '#5F6368'],
        };
    }

    /** Cek apakah ruangan bentrok dengan slot waktu yang diberikan */
    public function hasConflict(string $date, string $startTime, string $endTime, ?int $excludeBookingId = null): bool
    {
        return $this->bookings()
            ->where('date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->when($excludeBookingId, fn($q) => $q->where('id', '!=', $excludeBookingId))
            ->where(function ($q) use ($startTime, $endTime) {
                // Overlap condition: start < other.end AND end > other.start
                $q->where('start_time', '<', $endTime)
                  ->where('end_time', '>', $startTime);
            })->exists();
    }

    /* ========================================================
     * RELATIONSHIPS
     * ======================================================== */

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'room_facilities');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
