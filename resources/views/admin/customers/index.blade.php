@extends('admin.layouts.app')

@section('title', 'Kelola Pelanggan')
@section('page_title', 'Kelola Pelanggan')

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
                <p class="wds-eyebrow">Basis pelanggan</p>
                <h2 class="wds-title">Kelola Pelanggan</h2>
                <p class="wds-page-subtitle">Lihat kontak, alamat, dan riwayat order pelanggan.</p>
            </div>
            <a href="{{ route('admin.customers.create') }}" class="wds-btn wds-btn-primary">+ Tambah Pelanggan</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau telepon"
                        class="wds-input w-full sm:w-72">
                </div>
                <button type="submit" class="wds-btn wds-btn-secondary">Cari</button>
            </form>
        </div>

        <div class="wds-card">
            @if($customers->count() > 0)
                <div class="wds-table-shell">
                    <table class="wds-table">
                        <thead>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Jumlah Pesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                                <tr>
                                    <td class="font-semibold">{{ $customer->name }}</td>
                                    <td>{{ $customer->phone }}</td>
                                    <td>{{ $customer->email ?? '-' }}</td>
                                    <td>{{ $customer->address ?? '-' }}</td>
                                    <td><span class="wds-chip wds-chip-active">{{ $customer->orders->count() }}</span></td>
                                    <td>
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.customers.edit', $customer) }}" class="wds-btn wds-btn-secondary">Edit</a>
                                            <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="wds-btn wds-btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $customers->links() }}
                </div>
            @else
                <div class="wds-empty">
                    <p class="text-lg font-semibold text-gray-700">Belum ada data pelanggan</p>
                    <a href="{{ route('admin.customers.create') }}" class="wds-btn wds-btn-primary mt-4">Tambah Pelanggan Pertama</a>
                </div>
            @endif
        </div>
    </div>
@endsection
