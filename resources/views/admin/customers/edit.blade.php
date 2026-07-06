@extends('admin.layouts.app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Edit Pelanggan')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Pelanggan</p>
                <h2 class="wds-title">Edit Pelanggan</h2>
                <p class="wds-page-subtitle">Perbarui informasi profil pelanggan yang tersimpan.</p>
            </div>
        </div>

        <div class="wds-card max-w-2xl">
            <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-field">
                    <label class="wds-label">Nama Pelanggan *</label>
                    <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="wds-input">
                    @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Telepon *</label>
                    <input type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" class="wds-input">
                    @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="wds-input">
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-field">
                    <label class="wds-label">Alamat</label>
                    <textarea name="address" rows="4" class="wds-textarea">{{ old('address', $customer->address) }}</textarea>
                    @error('address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="wds-alert-success">
                    <span>ℹ</span>
                    <span>Pelanggan ini memiliki {{ $customer->orders->count() }} pesanan terkait.</span>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.customers.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
