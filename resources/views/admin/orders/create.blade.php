@extends('admin.layouts.app')

@section('title', 'Tambah Pesanan')
@section('page_title', 'Tambah Pesanan Baru')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Buat pesanan baru</p>
                <h2 class="wds-title">Tambah Pesanan</h2>
                <p class="wds-page-subtitle">Isi detail order dan lampiran desain dengan format yang konsisten.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="wds-btn wds-btn-secondary">← Kembali</a>
        </div>

        <div class="wds-card">
            <form method="POST" action="{{ route('admin.orders.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="wds-grid-2">
                    <div class="space-y-4">
                        <div class="wds-field">
                            <label class="wds-label">Kode Order</label>
                            <input type="text" name="kode_order" value="{{ old('kode_order') }}" class="wds-input" placeholder="Contoh: ORD-2026-001">
                            @error('kode_order')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Customer</label>
                            <div class="flex gap-2 items-center">
                                <select name="customer_id" class="wds-select">
                                    <option value="">Pilih customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                                <button type="button" id="addCustomerButton" class="wds-btn wds-btn-primary">
                                    + Baru
                                </button>
                            </div>
                            @error('customer_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Jenis Produk</label>
                            <input type="text" name="product_type" value="{{ old('product_type') }}" class="wds-input" placeholder="Contoh: Kaos, Tote Bag, Topi">
                            @error('product_type')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Jumlah</label>
                            <input type="number" name="quantity" value="{{ old('quantity') }}" class="wds-input" min="1">
                            @error('quantity')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="wds-field">
                            <label class="wds-label">Tanggal Masuk</label>
                            <input type="date" name="entry_date" value="{{ old('entry_date', now()->format('Y-m-d')) }}" class="wds-input">
                            @error('entry_date')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Tanggal Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline') }}" class="wds-input">
                            @error('deadline')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Total Harga</label>
                            <input type="number" name="total_price" value="{{ old('total_price') }}" class="wds-input" placeholder="Contoh: 150000" min="0">
                            @error('total_price')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Bayar</label>
                            <input type="number" name="paid_amount" value="{{ old('paid_amount') }}" class="wds-input" placeholder="Jumlah sudah dibayar" min="0">
                            @error('paid_amount')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Catatan Pesanan</label>
                            <textarea name="notes" rows="4" class="wds-textarea" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                            @error('notes')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Lampiran Desain</label>
                            <input type="file" name="design_files[]" multiple class="w-full text-sm text-gray-900" accept="image/*,application/pdf">
                            @error('design_files.*')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.orders.index') }}" class="wds-btn wds-btn-secondary">Batal</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="customerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
        <div class="w-full max-w-xl rounded-3xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Tambah Customer Baru</h2>
                    <p class="mt-2 text-sm text-gray-600">Masukkan detail customer dan langsung pilih untuk pesanan.</p>
                </div>
                <button type="button" id="closeCustomerModal" class="text-gray-400 hover:text-gray-700">✕</button>
            </div>

            <form id="customerForm" class="mt-6 space-y-4">
                @csrf
                <div class="wds-field">
                    <label class="wds-label">Nama Customer</label>
                    <input type="text" name="name" class="wds-input" placeholder="Nama lengkap atau nama usaha">
                    <p id="customerNameError" class="mt-2 text-sm text-red-600 hidden"></p>
                </div>
                <div class="wds-field">
                    <label class="wds-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="wds-input" placeholder="08xxxxxxxxxx">
                    <p id="customerPhoneError" class="mt-2 text-sm text-red-600 hidden"></p>
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" id="cancelCustomerModal" class="wds-btn wds-btn-secondary">Batal</button>
                    <button type="submit" class="wds-btn wds-btn-primary">Simpan Customer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('customerModal');
            const openButton = document.getElementById('addCustomerButton');
            const closeButton = document.getElementById('closeCustomerModal');
            const cancelButton = document.getElementById('cancelCustomerModal');
            const customerForm = document.getElementById('customerForm');
            const selectCustomer = document.querySelector('select[name="customer_id"]');
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function toggleModal(show) {
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('flex', show);
            }

            openButton.addEventListener('click', function () {
                toggleModal(true);
            });

            closeButton.addEventListener('click', function () {
                toggleModal(false);
            });

            cancelButton.addEventListener('click', function () {
                toggleModal(false);
            });

            customerForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                document.getElementById('customerNameError').classList.add('hidden');
                document.getElementById('customerPhoneError').classList.add('hidden');

                const formData = new FormData(customerForm);
                const response = await fetch('{{ route('admin.customers.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (response.ok) {
                    const customer = await response.json();
                    const option = document.createElement('option');
                    option.value = customer.id;
                    option.textContent = customer.name;
                    option.selected = true;
                    selectCustomer.appendChild(option);
                    toggleModal(false);
                    customerForm.reset();
                } else if (response.status === 422) {
                    const data = await response.json();
                    if (data.errors.name) {
                        const errorField = document.getElementById('customerNameError');
                        errorField.textContent = data.errors.name[0];
                        errorField.classList.remove('hidden');
                    }
                    if (data.errors.phone) {
                        const errorField = document.getElementById('customerPhoneError');
                        errorField.textContent = data.errors.phone[0];
                        errorField.classList.remove('hidden');
                    }
                }
            });
        });
    </script>
@endsection
