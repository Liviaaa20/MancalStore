@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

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
                <p class="wds-eyebrow">Lihat detail</p>
                <h2 class="wds-title">Detail Pesanan</h2>
                <p class="wds-page-subtitle">Ringkasan lengkap order, pelanggan, dan pembayaran.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="wds-btn wds-btn-secondary">← Kembali ke daftar</a>
        </div>

        <div class="wds-card">
            @include('admin.orders.partials.status-stepper', ['order' => $order])

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
                <div class="space-y-4">
                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                        <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Informasi Order</h3>
                        <div class="mt-4 space-y-3 text-sm text-gray-700">
                            <p><span class="font-semibold">Kode:</span> {{ $order->kode_order }}</p>
                            <p><span class="font-semibold">Produk:</span> {{ $order->product_type }}</p>
                            <p><span class="font-semibold">Qty:</span> {{ $order->quantity }}</p>
                            <p><span class="font-semibold">Deadline:</span> {{ $order->deadline->format('d M Y') }}</p>
                            <p><span class="font-semibold">Status:</span> @include('admin.orders.partials.status-badge', ['status' => $order->status])</p>
                            <p><span class="font-semibold">Sisa Bayar:</span> Rp {{ number_format($order->remainingPayment(), 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                        <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Informasi Customer</h3>
                        <div class="mt-4 space-y-3 text-sm text-gray-700">
                            <p><span class="font-semibold">Nama:</span> {{ $order->customer->name }}</p>
                            <p><span class="font-semibold">Telepon:</span> {{ $order->customer->phone }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                        <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Ringkasan Pembayaran</h3>
                        <div class="mt-4 space-y-3 text-sm text-gray-700">
                            <p><span class="font-semibold">Total Harga:</span> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p><span class="font-semibold">Terbayar:</span> Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</p>
                            <p><span class="font-semibold">Status Pembayaran:</span>
                                @if($order->remainingPayment() === 0)
                                    <span class="text-green-700 font-semibold">Lunas</span>
                                @else
                                    <span class="text-orange-700 font-semibold">Belum Lunas</span>
                                @endif
                            </p>
                            <p><span class="font-semibold">Tanggal Pesanan:</span> {{ $order->created_at->format('d M Y') }}</p>
                            <p><span class="font-semibold">Terakhir diperbarui:</span> {{ $order->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                        <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Update Status</h3>
                        <div class="mt-4 flex flex-col gap-3">
                            <select id="orderStatusSelect" class="wds-select">
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button id="orderStatusUpdate" type="button" class="wds-btn wds-btn-primary">
                                Simpan Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Dokumen / Lampiran</h3>
                    <div class="mt-4 space-y-3 text-sm text-gray-700">
                        @if($order->files->isEmpty())
                            <p>Tidak ada file terunggah.</p>
                        @else
                            @foreach($order->files as $file)
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-4">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ basename($file->path) }}</p>
                                        <p class="text-xs text-gray-500">{{ $file->created_at->format('d M Y') }}</p>
                                    </div>
                                    <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 text-sm">Buka</a>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-gray-50 p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-gray-500">Aksi</h3>
                    <div class="mt-4 flex flex-col gap-3">
                        <a href="{{ route('admin.orders.edit', $order) }}" class="wds-btn wds-btn-primary text-center">Edit Pesanan</a>
                        <button type="button" id="deleteOrderButton" class="wds-btn wds-btn-danger">Hapus Pesanan</button>
                        <a href="{{ route('admin.orders.index') }}" class="wds-btn wds-btn-secondary text-center">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="deleteOrderModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
        <div class="w-full max-w-lg bg-white rounded-3xl p-6 shadow-xl">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Konfirmasi Hapus Pesanan</h3>
            <p class="text-gray-600 mb-6">Hapus pesanan <span class="font-semibold">{{ $order->kode_order }}</span>? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex items-center gap-3 justify-end">
                <button type="button" id="cancelDeleteModal" class="wds-btn wds-btn-secondary">Batal</button>
                <form id="deleteOrderForm" action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="wds-btn wds-btn-danger">Hapus Sekarang</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('orderStatusSelect');
            const updateButton = document.getElementById('orderStatusUpdate');
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const url = '{{ route('admin.orders.updateStatus', $order) }}';

            updateButton.addEventListener('click', async function () {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({status: statusSelect.value}),
                });

                if (response.ok) {
                    location.reload();
                }
            });

            const deleteModal = document.getElementById('deleteOrderModal');
            const deleteButton = document.getElementById('deleteOrderButton');
            const cancelButton = document.getElementById('cancelDeleteModal');

            deleteButton.addEventListener('click', function () {
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            });

            cancelButton.addEventListener('click', function () {
                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');
            });
        });
    </script>
@endsection
