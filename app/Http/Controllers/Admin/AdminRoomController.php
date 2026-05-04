<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminRoomController extends Controller
{
    /* ============================================================
     * INDEX
     * ============================================================ */
    public function index(Request $request)
    {
        $query = Room::withCount('bookings');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->latest()->paginate(15)->withQueryString();

        return view('admin.rooms.index', compact('rooms'));
    }

    /* ============================================================
     * CREATE
     * ============================================================ */
    public function create()
    {
        $facilities = Facility::orderBy('name')->get();
        return view('admin.rooms.create', compact('facilities'));
    }

    /* ============================================================
     * STORE
     * ============================================================ */
    public function store(StoreRoomRequest $request)
    {
        $validated = $request->validated();

        // Upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room = Room::create(\Arr::except($validated, ['facilities']));
        $room->facilities()->sync($validated['facilities'] ?? []);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil ditambahkan.");
    }

    /* ============================================================
     * SHOW
     * ============================================================ */
    public function show(Room $room)
    {
        $room->load('facilities');
        $recentBookings = $room->bookings()->with('user')->latest()->take(10)->get();
        return view('admin.rooms.show', compact('room', 'recentBookings'));
    }

    /* ============================================================
     * EDIT
     * ============================================================ */
    public function edit(Room $room)
    {
        $room->load('facilities');
        $facilities         = Facility::orderBy('name')->get();
        $selectedFacilities = $room->facilities->pluck('id')->toArray();
        return view('admin.rooms.edit', compact('room', 'facilities', 'selectedFacilities'));
    }

    /* ============================================================
     * UPDATE
     * ============================================================ */
    public function update(UpdateRoomRequest $request, Room $room)
    {
        $validated = $request->validated();

        // Upload gambar baru & hapus lama
        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update(\Arr::except($validated, ['facilities']));
        $room->facilities()->sync($validated['facilities'] ?? []);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil diperbarui.");
    }

    /* ============================================================
     * DESTROY
     * ============================================================ */
    public function destroy(Room $room)
    {
        $room->delete(); // soft delete

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil dihapus.");
    }
}
