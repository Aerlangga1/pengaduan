@props(['komentar', 'berita', 'depth' => 0])

<div class="komentar-item {{ $depth > 0 ? 'ml-6 mt-3 border-l-2 border-gray-300 pl-4' : 'bg-gray-50 rounded-lg p-4' }}">
    <div class="flex justify-between items-start mb-3">
        <div>
            <p class="font-semibold text-gray-900">{{ $komentar->user->username }}</p>
            <p class="text-sm text-gray-600">{{ $komentar->created_at->format('d F Y H:i') }}</p>
        </div>
        @if (auth()->check() && (auth()->user()->id == $komentar->user_id || auth()->user()->role == 'admin'))
            <form method="POST" action="{{ route('komentar.destroy', $komentar) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus komentar?')" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
            </form>
        @endif
    </div>
    
    <p class="mt-2 text-gray-700 mb-4">{{ $komentar->isi_komentar }}</p>

    <!-- Like/Dislike Voting -->
    <div class="flex items-center space-x-4 text-sm mb-4">
        @if (auth()->check())
            <form method="POST" action="{{ route('komentar.vote', $komentar) }}" style="display:inline">
                @csrf
                <input type="hidden" name="tipe" value="like">
                <button type="submit" class="flex items-center space-x-1 {{ $komentar->user_vote && $komentar->user_vote->tipe === 'like' ? 'text-blue-600 font-semibold' : 'text-gray-500 hover:text-blue-600' }}">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
                    </svg>
                    <span>{{ $komentar->likes_count }}</span>
                </button>
            </form>
            <form method="POST" action="{{ route('komentar.vote', $komentar) }}" style="display:inline">
                @csrf
                <input type="hidden" name="tipe" value="dislike">
                <button type="submit" class="flex items-center space-x-1 {{ $komentar->user_vote && $komentar->user_vote->tipe === 'dislike' ? 'text-red-600 font-semibold' : 'text-gray-500 hover:text-red-600' }}">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z"/>
                    </svg>
                    <span>{{ $komentar->dislikes_count }}</span>
                </button>
            </form>
        @else
            <span class="flex items-center space-x-1 text-gray-500">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
                </svg>
                <span>{{ $komentar->likes_count }}</span>
            </span>
            <span class="flex items-center space-x-1 text-gray-500">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z"/>
                </svg>
                <span>{{ $komentar->dislikes_count }}</span>
            </span>
        @endif
        
        @if (auth()->check())
            <button type="button" onclick="toggleReplyForm({{ $komentar->id }})" class="text-gray-500 hover:text-blue-600 font-medium">
                Balas
            </button>
        @endif

        @if ($komentar->replies->count() > 0)
            <span class="text-gray-400 text-xs">{{ $komentar->replies->count() }} balasan</span>
        @endif
    </div>

    <!-- Reply Form -->
    @if (auth()->check())
        <div id="reply-form-{{ $komentar->id }}" class="hidden bg-white rounded-lg p-3 mb-4 border border-gray-200">
            <form method="POST" action="{{ route('komentar.store', $berita) }}">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                <textarea name="isi_komentar" placeholder="Tulis balasan..." rows="3" class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:ring-blue-500 focus:border-blue-500" required></textarea>
                <div class="flex space-x-2 mt-2">
                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">Kirim</button>
                    <button type="button" onclick="toggleReplyForm({{ $komentar->id }})" class="px-3 py-1 bg-gray-300 text-gray-800 text-sm rounded hover:bg-gray-400">Batal</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Nested Replies (Recursive) -->
    @if ($komentar->replies->count() > 0)
        <div class="mt-4 space-y-3">
            @foreach ($komentar->replies()->latest()->get() as $reply)
                <x-komentar-item :komentar="$reply" :berita="$berita" :depth="$depth + 1" />
            @endforeach
        </div>
    @endif
</div>
