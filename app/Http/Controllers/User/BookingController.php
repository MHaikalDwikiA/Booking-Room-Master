<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /* ============================================================
     * INDEX — Daftar booking milik user
     * ============================================================ */
    public function index(Request $request)
    {
        $query = Booking::with('room')
            ->forUser(Auth::id())
            ->latest();

        // Filter status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('user.bookings.index', compact('bookings'));
    }

    /* ============================================================
     * CREATE — Form buat booking baru
     * ============================================================ */
    public function create(Request $request)
    {
        // room_id bisa dari query string (dari halaman daftar ruangan)
        $room = Room::where('status', 'available')
                    ->findOrFail($request->input('room_id', 0));

        return view('user.bookings.create', compact('room'));
    }

    /* ============================================================
     * STORE — Simpan booking baru
     * ============================================================ */
    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        // --- Cek konflik jadwal ---
        $room = Room::findOrFail($validated['room_id']);
        if ($room->hasConflict($validated['date'], $validated['start_time'], $validated['end_time'])) {
            return back()
                ->withErrors(['date' => 'Ruangan sudah dibooking pada rentang waktu tersebut. Pilih waktu lain.'])
                ->withInput();
        }

        Booking::create([
            ...$validated,
            'user_id' => Auth::id(),
            'status'  => 'pending',
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat dan menunggu persetujuan admin.');
    }

    /* ============================================================
     * SHOW — Detail booking
     * ============================================================ */
    public function show(Booking $booking)
    {
        $this->authorizeBooking($booking);
        $booking->load('room.facilities', 'user', 'approvedByUser');
        return view('user.bookings.show', compact('booking'));
    }

    /* ============================================================
     * EDIT — Form edit booking (hanya jika pending)
     * ============================================================ */
    public function edit(Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->canEdit(), 403, 'Booking ini sudah tidak dapat diedit.');
        $booking->load('room');
        return view('user.bookings.edit', compact('booking'));
    }

    /* ============================================================
     * UPDATE — Simpan perubahan booking
     * ============================================================ */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->canEdit(), 403, 'Booking ini sudah tidak dapat diedit.');

        $validated = $request->validated();

        // Cek konflik (kecualikan booking ini sendiri)
        if ($booking->room->hasConflict(
            $validated['date'],
            $validated['start_time'],
            $validated['end_time'],
            $booking->id
        )) {
            return back()
                ->withErrors(['date' => 'Ruangan sudah dibooking pada rentang waktu tersebut.'])
                ->withInput();
        }

        $booking->update($validated);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil diperbarui.');
    }

    /* ============================================================
     * CANCEL — Batalkan booking
     * ============================================================ */
    public function cancel(Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->canCancel(), 403, 'Booking ini tidak dapat dibatalkan.');

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    /* ============================================================
     * DESTROY — Hapus dari riwayat (hanya rejected/cancelled)
     * ============================================================ */
    public function destroy(Booking $booking)
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->canDelete(), 403, 'Booking ini tidak dapat dihapus.');

        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus dari riwayat.');
    }

    /* ============================================================
     * PRIVATE — Pastikan booking milik user yang sedang login
     * ============================================================ */
    private function authorizeBooking(Booking $booking): void
    {
        abort_unless($booking->user_id === Auth::id(), 403, 'Akses ditolak.');
    }
}
