@extends('admin.layouts.app')

@section('title', 'Edit Testimoni')
@section('page_title', 'Edit Testimoni')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Testimoni</p>
                <h2 class="wds-title">Edit Testimoni</h2>
                <p class="wds-page-subtitle">Perbarui testimoni pelanggan yang tampil di website.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Nama Client</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" class="wds-input">
                    @error('client_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Posisi/Jabatan</label>
                    <input type="text" name="client_title" value="{{ old('client_title', $testimonial->client_title) }}" class="wds-input">
                    @error('client_title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Testimoni</label>
                    <textarea name="content" rows="4" class="wds-textarea">{{ old('content', $testimonial->content) }}</textarea>
                    @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Rating</label>
                        <select name="rating" class="wds-input">
                            <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Bintang)</option>
                            <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Bintang)</option>
                            <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 Bintang)</option>
                            <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>⭐⭐ (2 Bintang)</option>
                            <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>⭐ (1 Bintang)</option>
                        </select>
                        @error('rating')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Foto Client</label>
                        @if($testimonial->image_path)
                            <img src="{{ Storage::url($testimonial->image_path) }}" alt="{{ $testimonial->client_name }}" class="mb-3 h-20 w-20 rounded-full object-cover">
                        @endif
                        <input type="file" name="image_path" accept="image/*" class="wds-input">
                        @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ $testimonial->is_active ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Aktif</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.testimonials.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Testimoni</button>
                </div>
            </form>
        </div>
    </div>
@endsection
