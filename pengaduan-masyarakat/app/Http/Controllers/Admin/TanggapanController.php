<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TanggapanController extends Controller
{
    public function show(Pengaduan $pengaduan)
    {
        return view('admin.tanggapan', compact('pengaduan'));
    }

    public function store(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'isi_tanggapan' => 'required',
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        Tanggapan::updateOrCreate(
            ['pengaduan_id' => $pengaduan->id],
            [
                'admin_id' => auth()->id(),
                'isi_tanggapan' => $request->isi_tanggapan
            ]
        );

        $pengaduan->update([
            'status' => $request->status
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Tanggapan berhasil disimpan');
    }

    public function downloadFoto(Pengaduan $pengaduan)
    {
        if (!$pengaduan->foto) {
            return redirect()->back()->with('error', 'Foto tidak tersedia');
        }

        return Storage::disk('public')->download($pengaduan->foto);
    }
}

