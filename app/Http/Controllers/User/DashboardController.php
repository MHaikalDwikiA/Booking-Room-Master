<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBooking   = Booking::forUser($user->id)->count();
        $activeBooking  = Booking::forUser($user->id)
                                  ->whereIn('status', ['pending', 'approved'])
                                  ->count();
        $availableRooms = Room::where('status', 'available')->count();

        $recentBookings = Booking::with('room')
                                  ->forUser($user->id)
                                  ->latest()
                                  ->take(5)
                                  ->get();

        return view('user.dashboard', compact(
            'totalBooking',
            'activeBooking',
            'availableRooms',
            'recentBookings'
        ));
    }
}
