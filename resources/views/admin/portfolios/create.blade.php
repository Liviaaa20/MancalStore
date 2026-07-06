@extends('admin.layouts.app')

@section('title', 'Tambah Portfolio')
@section('page_title', 'Tambah Portfolio Baru')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Portfolio</p>
                <h2 class="wds-title">Tambah Portfolio Baru</h2>
                <p class="wds-page-subtitle">Tambahkan karya terbaru yang ingin dipamerkan.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="wds-field">
                    <label class="wds-label">Judul Portfolio</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="wds-input">
                    @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Deskripsi</label>
                    <textarea name="description" rows="4" class="wds-textarea">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Kategori</label>
                    <input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Seragam Kantor" class="wds-input">
                    @error('category')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Gambar Portfolio *</label>
                    <input type="file" name="image_path" accept="image/*" required class="wds-input">
                    @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Aktif</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.portfolios.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Portfolio</button>
                </div>
            </form>
        </div>
    </div>
@endsection
