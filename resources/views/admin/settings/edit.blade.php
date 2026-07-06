@extends('admin.layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Perusahaan')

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
                <p class="wds-eyebrow">Identitas bisnis</p>
                <h2 class="wds-title">Pengaturan Perusahaan</h2>
                <p class="wds-page-subtitle">Perbarui profil bisnis dan kontak yang digunakan di website.</p>
            </div>
        </div>

        <div class="wds-card">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 max-w-4xl">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="wds-input">
                    @error('company_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Deskripsi Perusahaan</label>
                    <textarea name="company_description" rows="4" class="wds-textarea">{{ old('company_description', $settings['company_description']) }}</textarea>
                    @error('company_description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Telepon</label>
                        <input type="tel" name="company_phone" value="{{ old('company_phone', $settings['company_phone']) }}" class="wds-input">
                        @error('company_phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Email</label>
                        <input type="email" name="company_email" value="{{ old('company_email', $settings['company_email']) }}" class="wds-input">
                        @error('company_email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="wds-field">
                    <label class="wds-label">Alamat</label>
                    <textarea name="company_address" rows="3" class="wds-textarea">{{ old('company_address', $settings['company_address']) }}</textarea>
                    @error('company_address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-grid-2">
                    <div class="wds-field">
                        <label class="wds-label">Instagram</label>
                        <input type="text" name="company_instagram" value="{{ old('company_instagram', $settings['company_instagram']) }}" placeholder="@mancalstore" class="wds-input">
                        @error('company_instagram')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="wds-field">
                        <label class="wds-label">Facebook</label>
                        <input type="text" name="company_facebook" value="{{ old('company_facebook', $settings['company_facebook']) }}" placeholder="Mancal Store Official" class="wds-input">
                        @error('company_facebook')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.dashboard') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
