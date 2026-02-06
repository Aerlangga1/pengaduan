<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Berita;
use App\Models\KomentarVote;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function store(Request $request, Berita $berita)
    {
        $request->validate([
            'isi_komentar' => 'required|string|max:500',
            'parent_id' => 'nullable|exists:komentars,id',
        ]);

        Komentar::create([
            'berita_id' => $berita->id,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
            'isi_komentar' => $request->isi_komentar,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan');
    }

    public function destroy(Komentar $komentar)
    {
        $this->authorize('delete', $komentar);
        $komentar->delete();
        return back()->with('success', 'Komentar berhasil dihapus');
    }

    /**
     * Vote (like/dislike) pada komentar
     */
    public function vote(Request $request, Komentar $komentar)
    {
        $request->validate([
            'tipe' => 'required|in:like,dislike',
        ]);

        // Cek apakah sudah ada vote dari user ini
        $existingVote = KomentarVote::where('komentar_id', $komentar->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingVote) {
            // Jika sama tipe, hapus vote (toggle off)
            if ($existingVote->tipe === $request->tipe) {
                $existingVote->delete();
                return back()->with('success', 'Vote dihapus');
            }
            // Jika berbeda tipe, update vote
            $existingVote->update(['tipe' => $request->tipe]);
            return back()->with('success', 'Vote diperbarui');
        }

        // Buat vote baru
        KomentarVote::create([
            'komentar_id' => $komentar->id,
            'user_id' => auth()->id(),
            'tipe' => $request->tipe,
        ]);

        return back()->with('success', 'Vote berhasil disimpan');
    }
}

