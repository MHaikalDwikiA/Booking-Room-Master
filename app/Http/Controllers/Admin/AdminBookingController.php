<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{
    /* ============================================================
     * INDEX — Semua booking pending (halaman persetujuan)
     * ============================================================ */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room'])->pending()->latest();

        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('room', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $bookings     = $query->paginate(15)->withQueryString();
        $pendingCount = Booking::pending()->count();
        $todayCount   = Booking::whereDate('date', today())->count();
        $favoriteRoom = Booking::select('room_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('room_id')
            ->orderByDesc('total')
            ->with('room')
            ->first()
            ?->room?->name ?? '-';

        return view('admin.bookings.index', compact(
            'bookings', 'pendingCount', 'todayCount', 'favoriteRoom'
        ));
    }

    /* ============================================================
     * SHOW — Detail booking untuk admin
     * ============================================================ */
    public function show(Booking $booking)
    {
        $booking->load('user', 'room.facilities', 'approvedByUser');
        return view('admin.bookings.show', compact('booking'));
    }

    /* ============================================================
     * APPROVE
     * ============================================================ */
    public function approve(Booking $booking)
    {
        abort_unless($booking->isPending(), 422, 'Booking tidak dalam status pending.');

        $booking->update([
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Booking {$booking->user->name} berhasil disetujui.");
    }

    /* ============================================================
     * REJECT
     * ============================================================ */
    public function reject(Request $request, Booking $booking)
    {
        abort_unless($booking->isPending(), 422, 'Booking tidak dalam status pending.');

        $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $booking->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by'      => Auth::id(),
            'approved_at'      => now(),
        ]);

        return back()->with('success', "Booking {$booking->user->name} berhasil ditolak.");
    }

    /* ============================================================
     * ALL — Riwayat semua booking (semua status)
     * ============================================================ */
    public function all(Request $request)
    {
        $query = Booking::with(['user', 'room'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $bookings = $query->paginate(20)->withQueryString();

        return view('admin.bookings.all', compact('bookings'));
    }
}
