<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'petugas')->withCount('tanggapans');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }
        
        $petugas = $query->paginate(10);
        
        $stats = [
            'active_petugas' => User::where('role', 'petugas')
                ->whereHas('tanggapans', function($query) {
                    $query->whereMonth('created_at', now()->month);
                })
                ->count(),
            'total_tanggapan' => \App\Models\Tanggapan::count(),
            'tanggapan_bulan_ini' => \App\Models\Tanggapan::whereMonth('created_at', now()->month)->count(),
        ];
        
        return view('admin.user.index', compact('petugas', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:16|unique:users',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'no_telp' => 'required|string|max:15',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'username' => $request->username,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun petugas berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403);
        }
        return view('admin.user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403);
        }
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403);
        }

        $request->validate([
            'nik' => 'required|string|max:16|unique:users,nik,' . $user->id,
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'no_telp' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->nik = $request->nik;
        $user->name = $request->name;
        $user->username = $request->username;
        $user->no_telp = $request->no_telp;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akun petugas berhasil diupdatekan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403);
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Akun petugas berhasil dihapus');
    }
}

