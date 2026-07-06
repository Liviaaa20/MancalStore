@extends('admin.layouts.app')

@section('title', 'Edit Portfolio')
@section('page_title', 'Edit Portfolio')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Portfolio</p>
                <h2 class="wds-title">Edit Portfolio</h2>
                <p class="wds-page-subtitle">Perbarui karya yang tampil di galeri website.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Judul Portfolio</label>
                    <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" class="wds-input">
                    @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Deskripsi</label>
                    <textarea name="description" rows="4" class="wds-textarea">{{ old('description', $portfolio->description) }}</textarea>
                    @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $portfolio->category) }}" class="wds-input">
                    @error('category')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Gambar Portfolio</label>
                    <img src="{{ Storage::url($portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="mb-3 h-40 w-full object-cover rounded-xl">
                    <input type="file" name="image_path" accept="image/*" class="wds-input">
                    @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ $portfolio->is_active ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Aktif</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.portfolios.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Portfolio</button>
                </div>
            </form>
        </div>
    </div>
@endsection
