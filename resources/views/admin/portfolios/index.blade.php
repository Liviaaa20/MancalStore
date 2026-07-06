@extends('admin.layouts.app')

@section('title', 'Kelola Portfolio')
@section('page_title', 'Kelola Portfolio')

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
                <p class="wds-eyebrow">Pameran kerja</p>
                <h2 class="wds-title">Kelola Portfolio</h2>
                <p class="wds-page-subtitle">Tampilkan proyek terbaik yang sudah selesai.</p>
            </div>
            <a href="{{ route('admin.portfolios.create') }}" class="wds-btn wds-btn-primary">+ Tambah Portfolio</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.portfolios.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari portfolio"
                        class="wds-input w-full sm:w-72">
                </div>
                <button type="submit" class="wds-btn wds-btn-secondary">Cari</button>
            </form>
        </div>

        <div class="wds-grid-3">
            @foreach($portfolios as $portfolio)
                <div class="wds-card overflow-hidden p-0">
                    <img src="{{ Storage::url($portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $portfolio->title }}</h3>
                                @if($portfolio->category)
                                    <p class="text-xs text-indigo-600">{{ $portfolio->category }}</p>
                                @endif
                            </div>
                            @if($portfolio->is_active)
                                <span class="wds-chip wds-chip-active">Aktif</span>
                            @else
                                <span class="wds-chip wds-chip-inactive">Nonaktif</span>
                            @endif
                        </div>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $portfolio->description }}</p>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="flex-1 wds-btn wds-btn-primary text-center">Edit</a>
                            <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" class="flex-1" onsubmit="return confirm('Hapus portfolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full wds-btn wds-btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $portfolios->links() }}
        </div>
    </div>
@endsection
