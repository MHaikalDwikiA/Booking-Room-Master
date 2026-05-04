<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /** Daftar ruangan dengan filter */
    public function index(Request $request)
    {
        $query = Room::with('facilities')->where('status', '!=', 'maintenance');

        // Filter kapasitas
        if ($request->filled('capacity')) {
            match ($request->capacity) {
                'small'  => $query->where('capacity', '<=', 10),
                'medium' => $query->whereBetween('capacity', [11, 30]),
                'large'  => $query->where('capacity', '>', 30),
                default  => null,
            };
        }

        // Filter fasilitas
        if ($request->filled('facility')) {
            $query->whereHas('facilities', fn($q) => $q->where('facilities.id', $request->facility));
        }

        // Filter pencarian nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $rooms      = $query->paginate(9)->withQueryString();
        $facilities = Facility::orderBy('name')->get();

        return view('user.rooms.index', compact('rooms', 'facilities'));
    }

    /** Detail satu ruangan */
    public function show(Room $room)
    {
        $room->load('facilities');
        return view('user.rooms.show', compact('room'));
    }
}
