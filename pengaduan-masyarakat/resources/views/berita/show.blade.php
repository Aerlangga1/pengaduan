@extends('layouts.app')

@section('content')
<script>
function toggleReplyForm(komentarId) {
    const form = document.getElementById('reply-form-' + komentarId);
    if (form) {
        form.classList.toggle('hidden');
    }
}
</script>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            @if ($berita->foto)
                <img src="{{ Storage::url($berita->foto) }}" alt="{{ $berita->judul }}" class="w-full h-96 object-cover">
            @else
                <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
            @endif

            <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $berita->judul }}</h1>
                        <div class="flex items-center text-gray-600 text-sm">
                            <span class="font-semibold">{{ $berita->user->username }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $berita->created_at->format('d F Y H:i') }}</span>
                        </div>
                        @if ($berita->edited_by)
                            <div class="text-xs text-gray-400 mt-1">
                                Telah diedit oleh {{ $berita->editedBy->username ?? $berita->editedBy->name ?? 'Pengguna' }}
                                pada {{ $berita->updated_at->format('d F Y H:i') }}
                            </div>
                        @endif
                    </div>
                    @if (auth()->check() && (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas'))
                        <div class="flex space-x-2">
                            <a href="{{ route('berita.edit', $berita) }}"
                                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                            <form method="POST" action="{{ route('berita.destroy', $berita) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin?')"
                                    class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="prose max-w-none mb-8">
                    {!! nl2br($berita->isi) !!}
                </div>

                <hr class="my-8">

                <!-- Komentar Section -->
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Komentar ({{ $berita->komentars->count() }})</h2>

                    @if (auth()->check())
                        <form method="POST" action="{{ route('komentar.store', $berita) }}" class="mb-8">
                            @csrf
                            <div class="mb-4">
                                <label for="isi_komentar" class="block text-sm font-medium text-gray-900 mb-2">Tambah
                                    Komentar</label>
                                <textarea name="isi_komentar" id="isi_komentar" rows="4"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Tulis komentar Anda..." required></textarea>
                                @error('isi_komentar')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Kirim
                                Komentar</button>
                        </form>
                    @else
                        <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-400">
                            <p class="text-yellow-700"><a href="{{ route('login') }}"
                                    class="font-semibold underline">Masuk</a> untuk memberikan komentar</p>
                        </div>
                    @endif

                    <div class="space-y-6">
                        @forelse($berita->komentars()->whereNull('parent_id')->latest()->get() as $komentar)
                            <x-komentar-item :komentar="$komentar" :berita="$berita" />
                        @empty
                            <p class="text-gray-500 py-8 text-center">Belum ada komentar</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('berita.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke Berita</a>
        </div>
    </div>
@endsection
