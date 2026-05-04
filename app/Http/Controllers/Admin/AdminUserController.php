<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /* ============================================================
     * INDEX
     * ============================================================ */
    public function index(Request $request)
    {
        $query = User::withCount('bookings')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /* ============================================================
     * CREATE
     * ============================================================ */
    public function create()
    {
        return view('admin.users.create');
    }

    /* ============================================================
     * STORE
     * ============================================================ */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /* ============================================================
     * SHOW
     * ============================================================ */
    public function show(User $user)
    {
        $user->loadCount('bookings');
        $recentBookings = $user->bookings()->with('room')->latest()->take(10)->get();
        return view('admin.users.show', compact('user', 'recentBookings'));
    }

    /* ============================================================
     * EDIT
     * ============================================================ */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /* ============================================================
     * UPDATE
     * ============================================================ */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if (filled($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" berhasil diperbarui.");
    }

    /* ============================================================
     * DESTROY
     * ============================================================ */
    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Tidak dapat menghapus akun sendiri.');

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" berhasil dihapus.");
    }

    /* ============================================================
     * TOGGLE STATUS (Aktifkan / Nonaktifkan)
     * ============================================================ */
    public function toggleStatus(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Tidak dapat menonaktifkan akun sendiri.');

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User \"{$user->name}\" berhasil {$label}.");
    }
}
