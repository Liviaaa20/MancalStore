@extends('admin.layouts.app')

@section('title', 'Kelola Layanan')
@section('page_title', 'Kelola Layanan')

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
                <p class="wds-eyebrow">Paket layanan</p>
                <h2 class="wds-title">Kelola Layanan</h2>
                <p class="wds-page-subtitle">Atur daftar layanan yang tampil di website.</p>
            </div>
            <a href="{{ route('admin.services.create') }}" class="wds-btn wds-btn-primary">+ Tambah Layanan</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.services.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari layanan"
                        class="wds-input w-full sm:w-72">
                </div>
                <button type="submit" class="wds-btn wds-btn-secondary">Cari</button>
            </form>
        </div>

        <div class="wds-grid-3">
            @foreach($services as $service)
                <div class="wds-card">
                    @if($service->image_path)
                        <img src="{{ Storage::url($service->image_path) }}" alt="{{ $service->title }}" class="w-full h-40 object-cover rounded-xl mb-4">
                    @endif
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 text-lg">{{ $service->title }}</h3>
                            @if($service->icon)
                                <p class="text-2xl">{{ $service->icon }}</p>
                            @endif
                        </div>
                        @if($service->is_active)
                            <span class="wds-chip wds-chip-active">Aktif</span>
                        @else
                            <span class="wds-chip wds-chip-inactive">Nonaktif</span>
                        @endif
                    </div>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $service->description }}</p>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.services.edit', $service) }}" class="flex-1 wds-btn wds-btn-primary text-center">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="flex-1" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full wds-btn wds-btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $services->links() }}
        </div>
    </div>
@endsection
