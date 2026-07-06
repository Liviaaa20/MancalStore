@extends('admin.layouts.app')

@section('title', 'Edit Pesanan')
@section('page_title', 'Edit Pesanan')

@section('content')
    <div class="wds-page">
        <div class="wds-page-head">
            <div>
                <p class="wds-eyebrow">Perbarui pesanan</p>
                <h2 class="wds-title">Edit Pesanan</h2>
                <p class="wds-page-subtitle">Sesuaikan detail order, pembayaran, dan lampiran desain.</p>
            </div>
            <a href="{{ route('admin.orders.show', $order) }}" class="wds-btn wds-btn-secondary">← Kembali</a>
        </div>

        <div class="wds-card">
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="wds-grid-2">
                    <div class="space-y-4">
                        <div class="wds-field">
                            <label class="wds-label">Kode Order</label>
                            <input type="text" name="kode_order" value="{{ old('kode_order', $order->kode_order) }}" class="wds-input">
                            @error('kode_order')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Customer</label>
                            <select name="customer_id" class="wds-select">
                                <option value="">Pilih customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Jenis Produk</label>
                            <input type="text" name="product_type" value="{{ old('product_type', $order->product_type) }}" class="wds-input">
                            @error('product_type')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Jumlah</label>
                            <input type="number" name="quantity" value="{{ old('quantity', $order->quantity) }}" class="wds-input" min="1">
                            @error('quantity')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="wds-field">
                            <label class="wds-label">Tanggal Masuk</label>
                            <input type="date" name="entry_date" value="{{ old('entry_date', $order->entry_date->format('Y-m-d')) }}" class="wds-input">
                            @error('entry_date')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Tanggal Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline', $order->deadline->format('Y-m-d')) }}" class="wds-input">
                            @error('deadline')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Total Harga</label>
                            <input type="number" name="total_price" value="{{ old('total_price', $order->total_price) }}" class="wds-input" min="0">
                            @error('total_price')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Bayar</label>
                            <input type="number" name="paid_amount" value="{{ old('paid_amount', $order->paid_amount) }}" class="wds-input" min="0">
                            @error('paid_amount')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Catatan Pesanan</label>
                            <textarea name="notes" rows="4" class="wds-textarea" placeholder="Catatan tambahan...">{{ old('notes', $order->notes) }}</textarea>
                            @error('notes')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="wds-field">
                            <label class="wds-label">Lampiran Desain</label>
                            <input type="file" name="design_files[]" multiple class="w-full text-sm text-gray-900" accept="image/*,application/pdf">
                            @error('design_files.*')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                @if($order->files->isNotEmpty())
                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-4">
                        <h3 class="text-base font-semibold text-gray-900 mb-3">Lampiran Desain Saat Ini</h3>
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($order->files as $file)
                                <div class="rounded-2xl bg-white border border-gray-200 p-4 shadow-sm">
                                    <p class="text-sm font-semibold text-gray-800">{{ basename($file->path) }}</p>
                                    <p class="text-xs text-gray-500">{{ $file->created_at->format('d M Y') }}</p>
                                    <div class="mt-4 flex items-center gap-2">
                                        <a href="{{ Storage::url($file->path) }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-700">Lihat</a>
                                        <form method="POST" action="{{ route('admin.order-files.destroy', $file) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.orders.show', $order) }}" class="wds-btn wds-btn-secondary">Kembali</a>
                    <button type="submit" class="wds-btn wds-btn-primary">Perbarui Pesanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
