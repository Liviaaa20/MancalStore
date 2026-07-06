@extends('admin.layouts.app')

@section('title', 'Edit Artikel')
@section('page_title', 'Edit Artikel')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Artikel</p>
                <h2 class="wds-title">Edit Artikel</h2>
                <p class="wds-page-subtitle">Perbarui artikel dan ringkasan yang tampil di blog.</p>
            </div>
        </div>

        <div class="wds-card max-w-4xl">
            <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Judul Artikel</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" class="wds-input">
                    @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Gambar Artikel</label>
                        @if($article->image_path)
                            <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="mb-3 h-32 w-full object-cover rounded-xl">
                        @endif
                        <input type="file" name="image_path" accept="image/*" class="wds-input">
                        @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Excerpt</label>
                        <input type="text" name="excerpt" value="{{ old('excerpt', $article->excerpt) }}" class="wds-input">
                        @error('excerpt')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="wds-field">
                    <label class="wds-label">Konten Artikel</label>
                    <textarea name="content" rows="8" class="wds-textarea font-mono">{{ old('content', $article->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-2">Anda dapat menggunakan HTML tags untuk pemformatan.</p>
                    @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_published" value="1" {{ $article->is_published ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Publikasikan</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.articles.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Artikel</button>
                </div>
            </form>
        </div>
    </div>
@endsection
