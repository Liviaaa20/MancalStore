@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')
@section('page_title', 'Kelola Artikel')

@section('content')
    <div class="wds-page">
        @if(session('success'))
            <div class="wds-alert-success">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Konten blog</p>
                <h2 class="wds-title">Kelola Artikel</h2>
                <p class="wds-page-subtitle">Atur konten edukatif dan promosi yang tampil di website.</p>
            </div>
            <a href="{{ route('admin.articles.create') }}" class="wds-btn wds-btn-primary">+ Tambah Artikel</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.articles.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel"
                        class="wds-input w-full sm:w-72">
                </div>
                <button type="submit" class="wds-btn wds-btn-secondary">Cari</button>
            </form>
        </div>

        <div class="space-y-4">
            @foreach($articles as $article)
                <div class="wds-card flex gap-4">
                    @if($article->image_path)
                        <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-32 h-32 object-cover rounded-xl flex-shrink-0">
                    @endif
                    <div class="flex-1">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg">{{ $article->title }}</h3>
                                <p class="text-sm text-gray-500">{{ $article->slug }}</p>
                                <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $article->excerpt ?: Str::limit(strip_tags($article->content), 100) }}</p>
                                @if($article->published_at)
                                    <p class="text-xs text-gray-500 mt-2">Dipublikasikan: {{ $article->published_at->format('d M Y') }}</p>
                                @endif
                            </div>
                            <div class="flex gap-2 flex-shrink-0">
                                @if($article->is_published)
                                    <span class="wds-chip wds-chip-active">Dipublikasikan</span>
                                @else
                                    <span class="wds-chip wds-chip-inactive">Draft</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="wds-btn wds-btn-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="wds-btn wds-btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    </div>
@endsection
