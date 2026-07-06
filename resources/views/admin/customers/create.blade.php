@extends('admin.layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan Baru')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Pelanggan</p>
                <h2 class="wds-title">Tambah Pelanggan Baru</h2>
                <p class="wds-page-subtitle">Buat profil pelanggan baru dan simpan kontaknya.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-6">
                @csrf

                <div class="wds-field">
                    <label class="wds-label">Nama Pelanggan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="wds-input" placeholder="Masukkan nama pelanggan">
                    @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Telepon *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="wds-input" placeholder="Contoh: 0812-3456-7890">
                    @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="wds-input" placeholder="Contoh: pelanggan@email.com">
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Alamat</label>
                    <textarea name="address" rows="4" class="wds-textarea" placeholder="Masukkan alamat lengkap pelanggan">{{ old('address') }}</textarea>
                    @error('address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.customers.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
