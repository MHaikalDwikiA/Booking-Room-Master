<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRooms      = Room::count();
        $availableRooms  = Room::where('status', 'available')->count();
        $totalBookings   = Booking::count();
        $pendingBookings = Booking::pending()->count();

        // Bar chart: booking per hari dalam 7 hari terakhir (Senin→Minggu minggu ini)
        $weeklyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $weeklyStats[] = Booking::whereDate('created_at', $date)->count();
        }

        // 8 aktivitas terbaru
        $recentActivities = Booking::with(['user', 'room'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'totalBookings',
            'pendingBookings',
            'weeklyStats',
            'recentActivities'
        ));
    }
}
