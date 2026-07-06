@extends('admin.layouts.app')

@section('title', 'Tambah Testimoni')
@section('page_title', 'Tambah Testimoni Baru')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Testimoni</p>
                <h2 class="wds-title">Tambah Testimoni Baru</h2>
                <p class="wds-page-subtitle">Simpan pengalaman pelanggan yang akan ditampilkan.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="wds-field">
                    <label class="wds-label">Nama Client</label>
                    <input type="text" name="client_name" value="{{ old('client_name') }}" class="wds-input">
                    @error('client_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Posisi/Jabatan</label>
                    <input type="text" name="client_title" value="{{ old('client_title') }}" placeholder="Contoh: Manager, Pemilik Toko" class="wds-input">
                    @error('client_title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Testimoni</label>
                    <textarea name="content" rows="4" class="wds-textarea">{{ old('content') }}</textarea>
                    @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Rating</label>
                        <select name="rating" class="wds-input">
                            <option value="5" selected>⭐⭐⭐⭐⭐ (5 Bintang)</option>
                            <option value="4">⭐⭐⭐⭐ (4 Bintang)</option>
                            <option value="3">⭐⭐⭐ (3 Bintang)</option>
                            <option value="2">⭐⭐ (2 Bintang)</option>
                            <option value="1">⭐ (1 Bintang)</option>
                        </select>
                        @error('rating')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Foto Client</label>
                        <input type="file" name="image_path" accept="image/*" class="wds-input">
                        @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Aktif</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.testimonials.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Testimoni</button>
                </div>
            </form>
        </div>
    </div>
@endsection
