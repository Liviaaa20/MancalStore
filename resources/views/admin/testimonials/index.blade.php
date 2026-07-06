@extends('admin.layouts.app')

@section('title', 'Kelola Testimoni')
@section('page_title', 'Kelola Testimoni')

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
                <p class="wds-eyebrow">Kata pelanggan</p>
                <h2 class="wds-title">Kelola Testimoni</h2>
                <p class="wds-page-subtitle">Tampilkan bukti pengalaman pelanggan yang terverifikasi.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="wds-btn wds-btn-primary">+ Tambah Testimoni</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.testimonials.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari testimoni"
                        class="wds-input w-full sm:w-72">
                </div>
                <button type="submit" class="wds-btn wds-btn-secondary">Cari</button>
            </form>
        </div>

        <div class="space-y-4">
            @foreach($testimonials as $testimonial)
                <div class="wds-card">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                @if($testimonial->image_path)
                                    <img src="{{ Storage::url($testimonial->image_path) }}" alt="{{ $testimonial->client_name }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                                        {{ substr($testimonial->client_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $testimonial->client_name }}</h3>
                                    @if($testimonial->client_title)
                                        <p class="text-xs text-gray-500">{{ $testimonial->client_title }}</p>
                                    @endif
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm mt-3">{{ $testimonial->content }}</p>
                            <div class="flex items-center gap-1 mt-3">
                                @for($i = 0; $i < $testimonial->rating; $i++)
                                    <span class="text-yellow-400">★</span>
                                @endfor
                            </div>
                        </div>
                        <div class="flex gap-2">
                            @if($testimonial->is_active)
                                <span class="wds-chip wds-chip-active">Aktif</span>
                            @else
                                <span class="wds-chip wds-chip-inactive">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="wds-btn wds-btn-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="wds-btn wds-btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $testimonials->links() }}
        </div>
    </div>
@endsection
