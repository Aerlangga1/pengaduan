<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas') {
            $pengaduans = Pengaduan::latest()->paginate(10);
        } else {
            $pengaduans = auth()->user()->pengaduans()->latest()->paginate(10);
        }

        return view('pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create($data);
        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dibuat');
    }

    public function show(Pengaduan $pengaduan)
    {
        return view('pengaduan.show', compact('pengaduan'));
    }
}
