<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ===== USERS ===== */
        $admin = User::create([
            'name'     => 'Administrator',
            'username'    => 'admin@roombook.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'username'    => 'budi@roombook.id',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'status'   => 'active',
        ]);

        $user2 = User::create([
            'name'     => 'Siti Aminah',
            'username'    => 'siti@roombook.id',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'status'   => 'active',
        ]);

        /* ===== FACILITIES ===== */
        $facilities = collect([
            'Proyektor',
            'Smart TV',
            'WiFi',
            'AC',
            'Whiteboard',
            'Sound System',
            'Kamera',
            'Mic Nirkabel',
            'Video Conference',
        ])->map(fn($name) => Facility::create(['name' => $name]));

        /* ===== ROOMS ===== */
        $room1 = Room::create([
            'name'        => 'Ruang Rapat Alpha',
            'floor'       => 'Lantai 1',
            'capacity'    => 15,
            'description' => 'Ruangan modern untuk meeting tim, dilengkapi proyektor 4K dan whiteboard kaca.',
            'status'      => 'available',
        ]);
        $room1->facilities()->attach($facilities->whereIn('name', ['Proyektor', 'Whiteboard', 'WiFi', 'AC'])->pluck('id'));

        $room2 = Room::create([
            'name'        => 'Auditorium Utama',
            'floor'       => 'Lantai 3',
            'capacity'    => 150,
            'description' => 'Aula besar untuk seminar, pelatihan, dan presentasi. Dilengkapi sound system premium.',
            'status'      => 'used',
        ]);
        $room2->facilities()->attach($facilities->whereIn('name', ['Sound System', 'Proyektor', 'Mic Nirkabel', 'AC'])->pluck('id'));

        $room3 = Room::create([
            'name'        => 'Studio Podcast',
            'floor'       => 'Lantai 2',
            'capacity'    => 4,
            'description' => 'Ruangan intim dengan panel akustik untuk rekaman podcast dan video conference.',
            'status'      => 'maintenance',
        ]);
        $room3->facilities()->attach($facilities->whereIn('name', ['Kamera', 'Mic Nirkabel', 'Video Conference'])->pluck('id'));

        $room4 = Room::create([
            'name'        => 'Ruang Diskusi Gamma',
            'floor'       => 'Lantai 2',
            'capacity'    => 6,
            'description' => 'Ruangan brainstorming tim kecil dengan Smart TV untuk screen sharing.',
            'status'      => 'available',
        ]);
        $room4->facilities()->attach($facilities->whereIn('name', ['Smart TV', 'WiFi', 'Whiteboard'])->pluck('id'));

        /* ===== BOOKINGS ===== */
        Booking::create([
            'user_id'    => $user1->id,
            'room_id'    => $room1->id,
            'date'       => today()->addDays(1)->toDateString(),
            'start_time' => '09:00',
            'end_time'   => '11:00',
            'purpose'    => 'Meeting Koordinasi Tim Q4',
            'note'       => 'Mohon siapkan whiteboard.',
            'status'     => 'pending',
        ]);

        Booking::create([
            'user_id'     => $user2->id,
            'room_id'     => $room1->id,
            'date'        => today()->subDays(3)->toDateString(),
            'start_time'  => '13:00',
            'end_time'    => '15:00',
            'purpose'     => 'Sesi Training Karyawan Baru',
            'status'      => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        Booking::create([
            'user_id'          => $user1->id,
            'room_id'          => $room4->id,
            'date'             => today()->subDays(7)->toDateString(),
            'start_time'       => '14:00',
            'end_time'         => '16:00',
            'purpose'          => 'Pitching Vendor Campaign',
            'status'           => 'rejected',
            'rejection_reason' => 'Ruangan sudah dipesan tim lain untuk acara yang lebih mendesak.',
            'approved_by'      => $admin->id,
            'approved_at'      => now()->subDays(6),
        ]);
    }
}
