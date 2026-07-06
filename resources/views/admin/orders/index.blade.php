@extends('admin.layouts.app')

@section('title', 'Daftar Pesanan')
@section('page_title', 'Daftar Pesanan')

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
                <p class="wds-eyebrow">Kelola pesanan</p>
                <h2 class="wds-title">Daftar Pesanan</h2>
                <p class="wds-page-subtitle">Pantau status, tenggat, dan pembayaran dari satu tempat.</p>
            </div>
            <a href="{{ route('admin.orders.create') }}" class="wds-btn wds-btn-primary">+ Tambah Pesanan</a>
        </div>

        <div class="wds-toolbar">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="wds-toolbar-form">
                <div class="wds-field">
                    <label class="wds-label">Status</label>
                    <select name="status" class="wds-select">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ $selectedStatus === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="wds-field">
                    <label class="wds-label">Cari</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Kode order atau nama pelanggan"
                        class="wds-input w-full sm:w-72">
                </div>

                <button type="submit" class="wds-btn wds-btn-secondary">Filter</button>
            </form>
        </div>

        <div class="wds-table-shell">
            <table class="wds-table">
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Customer</th>
                        <th>Jenis Produk</th>
                        <th>Qty</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="{{ $order->isLate() ? 'is-late' : '' }}">
                            <td class="font-semibold" style="color: var(--teal);">{{ $order->kode_order }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->product_type }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ $order->deadline->format('d M Y') }}</td>
                            <td>
                                @include('admin.orders.partials.status-badge', ['status' => $order->status])
                            </td>
                            <td class="font-semibold">
                                @if($order->total_price !== null)
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-col gap-2">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="wds-btn wds-btn-secondary">Detail</a>
                                        <a href="{{ route('admin.orders.edit', $order) }}" class="wds-btn wds-btn-primary">Edit</a>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <select class="wds-select status-select">
                                            @foreach($statuses as $key => $label)
                                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" data-order-id="{{ $order->id }}" class="wds-btn wds-btn-secondary js-update-status">Update</button>
                                    </div>
                                    <button type="button" data-order-id="{{ $order->id }}" data-order-name="{{ $order->kode_order }}" class="wds-btn wds-btn-danger js-open-delete-modal">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>

        <div id="deleteOrderModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
            <div class="w-full max-w-lg bg-white rounded-3xl p-6 shadow-xl">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Konfirmasi Hapus Pesanan</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus pesanan <span id="deleteOrderName" class="font-semibold"></span>? Semua file desain terkait juga akan dihapus.</p>
                <div class="flex items-center gap-3 justify-end">
                    <button type="button" id="deleteOrderCancel" class="wds-btn wds-btn-secondary">Batal</button>
                    <form id="deleteOrderForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="wds-btn wds-btn-danger">Hapus Sekarang</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                document.querySelectorAll('.js-update-status').forEach(button => {
                    button.addEventListener('click', async function () {
                        const orderId = this.dataset.orderId;
                        const select = this.closest('td').querySelector('.status-select');
                        const status = select.value;
                        const url = `{{ url('admin/orders') }}/${orderId}/status`;

                        const response = await fetch(url, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({status}),
                        });

                        if (response.ok) {
                            location.reload();
                        }
                    });
                });

                const deleteModal = document.getElementById('deleteOrderModal');
                const deleteOrderName = document.getElementById('deleteOrderName');
                const deleteOrderForm = document.getElementById('deleteOrderForm');
                const deleteOrderCancel = document.getElementById('deleteOrderCancel');

                document.querySelectorAll('.js-open-delete-modal').forEach(button => {
                    button.addEventListener('click', function () {
                        const orderId = this.dataset.orderId;
                        const orderName = this.dataset.orderName;
                        deleteOrderName.textContent = orderName;
                        deleteOrderForm.action = `{{ url('admin/orders') }}/${orderId}`;
                        deleteModal.classList.remove('hidden');
                        deleteModal.classList.add('flex');
                    });
                });

                deleteOrderCancel.addEventListener('click', function () {
                    deleteModal.classList.add('hidden');
                    deleteModal.classList.remove('flex');
                });
            });
        </script>
    </div>
@endsection
