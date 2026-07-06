@extends('admin.layouts.app')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Layanan')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Layanan</p>
                <h2 class="wds-title">Edit Layanan</h2>
                <p class="wds-page-subtitle">Perbarui detail layanan yang tersedia.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Nama Layanan</label>
                    <input type="text" name="title" value="{{ old('title', $service->title) }}" class="wds-input">
                    @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Deskripsi</label>
                    <textarea name="description" rows="4" class="wds-textarea">{{ old('description', $service->description) }}</textarea>
                    @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Icon/Emoji</label>
                        <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="Contoh: 🧵" class="wds-input">
                        @error('icon')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Urutan</label>
                        <input type="number" name="order_number" value="{{ old('order_number', $service->order_number) }}" class="wds-input">
                        @error('order_number')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="wds-field">
                    <label class="wds-label">Gambar</label>
                    @if($service->image_path)
                        <img src="{{ Storage::url($service->image_path) }}" alt="{{ $service->title }}" class="mb-3 h-40 w-full object-cover rounded-xl">
                    @endif
                    <input type="file" name="image_path" accept="image/*" class="wds-input">
                    @error('image_path')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="text-sm font-semibold text-gray-700">Aktif</span>
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.services.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Layanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
