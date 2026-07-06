@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="wds">
    {{-- Header --}}
    <div class="flex items-end justify-between flex-wrap gap-2 mb-7 pb-5" style="border-bottom: 1.5px dashed var(--line);">
        <div>
            <p class="wds-eyebrow">Ringkasan &middot; {{ now()->format('d M Y') }}</p>
            <h1 class="wds-title">Dashboard</h1>
        </div>
    </div>

    {{-- Statistics Row (hang-tag style) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
        <!-- Total Orders -->
        <div class="wds-tag">
            <span class="wds-tag-icon" style="background: var(--teal-soft); color: var(--teal);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/></svg>
            </span>
            <p class="wds-tag-label">Total Pesanan</p>
            <h3 class="wds-tag-value" style="color: var(--teal);">{{ $totalOrders }}</h3>
        </div>

        <!-- Orders in Progress -->
        <div class="wds-tag">
            <span class="wds-tag-icon" style="background: var(--gold-soft); color: var(--gold);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M2 12h6" stroke-dasharray="0"/><path d="M10 12h1"/><path d="M15 12h1"/><path d="M20 12h2" /><circle cx="12.5" cy="12" r="2.3"/></svg>
            </span>
            <p class="wds-tag-label">Sedang Dikerjakan</p>
            <h3 class="wds-tag-value" style="color: var(--gold);">{{ $ordersInProgress }}</h3>
        </div>

        <!-- Orders Completed -->
        <div class="wds-tag">
            <span class="wds-tag-icon" style="background: #DCEBE1; color: #3E7A57;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.3l2.3 2.3 4.7-5"/></svg>
            </span>
            <p class="wds-tag-label">Selesai</p>
            <h3 class="wds-tag-value" style="color: #3E7A57;">{{ $ordersCompleted }}</h3>
        </div>

        <!-- Total Customers -->
        <div class="wds-tag">
            <span class="wds-tag-icon" style="background: #E3E7F0; color: #4A5C8C;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3.5 19c0-3 2.5-5 5.5-5s5.5 2 5.5 5"/><circle cx="17" cy="9" r="2.3"/><path d="M15.8 14.2c2.3.3 3.9 1.9 3.9 4.3"/></svg>
            </span>
            <p class="wds-tag-label">Total Pelanggan</p>
            <h3 class="wds-tag-value" style="color: #4A5C8C;">{{ $totalCustomers }}</h3>
        </div>

        <!-- Late Orders -->
        <div class="wds-tag">
            <span class="wds-tag-icon" style="background: var(--rust-soft); color: var(--rust);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5L21 19.5H3L12 3.5z"/><path d="M12 10v4"/><circle cx="12" cy="17" r="0.4" fill="currentColor"/></svg>
            </span>
            <p class="wds-tag-label">Terlambat</p>
            <h3 class="wds-tag-value" style="color: var(--rust);">{{ $lateOrders }}</h3>
        </div>
    </div>

    {{-- Revenue Panel (highlighted, with breakdown) --}}
    @php
        $paidPct = $totalRevenue > 0 ? ($totalPaid / $totalRevenue) * 100 : 0;
        $dpPct = $totalRevenue > 0 ? ($totalDP / $totalRevenue) * 100 : 0;
        $remainingPct = $totalRevenue > 0 ? ($remainingPayment / $totalRevenue) * 100 : 0;
    @endphp
    <div class="wds-panel wds-revenue mb-8">
        <div class="wds-panel-head">
            <span class="wds-panel-mark" style="background: var(--teal);"></span>
            <h2 class="wds-panel-title">Ringkasan Keuangan</h2>
        </div>

        <div class="wds-revenue-hero">
            <div>
                <p class="wds-ledger-label">Total Pendapatan</p>
                <h3 class="wds-revenue-total">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div style="text-align: right;">
                <div class="wds-revenue-pct-value">{{ number_format($paidPct, 0) }}%</div>
                <div class="wds-revenue-pct-label">sudah terbayar</div>
            </div>
        </div>

        <div class="wds-progress">
            <div class="wds-progress-bar" style="width: {{ min($paidPct, 100) }}%;"></div>
        </div>

        <div class="wds-revenue-grid">
            <div class="wds-revenue-item">
                <span class="wds-dot" style="background: #3E7A57;"></span>
                <div>
                    <p class="wds-ledger-label">Total Dibayar</p>
                    <p class="wds-revenue-item-value">Rp {{ number_format($totalPaid, 0, ',', '.') }} <span class="wds-revenue-item-pct">({{ number_format($paidPct, 0) }}%)</span></p>
                </div>
            </div>
            <div class="wds-revenue-item">
                <span class="wds-dot" style="background: var(--gold);"></span>
                <div>
                    <p class="wds-ledger-label">Total DP</p>
                    <p class="wds-revenue-item-value">Rp {{ number_format($totalDP, 0, ',', '.') }} <span class="wds-revenue-item-pct">({{ number_format($dpPct, 0) }}%)</span></p>
                </div>
            </div>
            <div class="wds-revenue-item">
                <span class="wds-dot" style="background: var(--clay);"></span>
                <div>
                    <p class="wds-ledger-label">Sisa Pembayaran</p>
                    <p class="wds-revenue-item-value">Rp {{ number_format($remainingPayment, 0, ',', '.') }} <span class="wds-revenue-item-pct">({{ number_format($remainingPct, 0) }}%)</span></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Production Pipeline (signature element) --}}
    <div class="wds-panel mb-6">
        <div class="wds-panel-head">
            <span class="wds-panel-mark" style="background: var(--gold);"></span>
            <h2 class="wds-panel-title">Jalur Produksi</h2>
        </div>
        <div class="wds-pipeline-scroll">
            @php
                $maxCount = max(array_values($ordersByStatus)) ?: 1;
                $pipelineColors = [
                    'Menunggu' => '#8B9678',
                    'Desain' => '#3A6B63',
                    'Produksi' => '#B98A2E',
                    'Bordir' => '#A8462E',
                    'Finishing' => '#C77F4A',
                    'Selesai' => '#3E7A57',
                    'Diambil' => '#22303F',
                ];
            @endphp
            <div class="wds-pipeline">
                <div class="wds-pipeline-track"></div>
                <div class="wds-pipeline-nodes">
                    @foreach($ordersByStatus as $status => $count)
                        @php
                            $nodeColor = $pipelineColors[$status] ?? '#5B6B78';
                            $size = 44 + (($count / $maxCount) * 30);
                        @endphp
                        <div class="wds-node">
                            <div class="wds-node-circle" style="width: {{ $size }}px; height: {{ $size }}px; background: {{ $nodeColor }};">
                                {{ $count }}
                            </div>
                            <span class="wds-node-label">{{ $status }}</span>
                            <span class="wds-node-count">{{ $count }} pesanan</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Analytics Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Product Distribution -->
        <div class="wds-panel">
            <div class="wds-panel-head">
                <span class="wds-panel-mark" style="background: var(--teal);"></span>
                <h2 class="wds-panel-title">Jenis Produk</h2>
            </div>
            @php
                $swatchPairs = [
                    ['#3A6B63', '#5C8B82'],
                    ['#B98A2E', '#D3AB5C'],
                    ['#A8462E', '#C46B4E'],
                    ['#4A5C8C', '#6E7FAA'],
                    ['#C77F4A', '#DBA377'],
                    ['#8B9678', '#A9B394'],
                ];
                $pi = 0;
            @endphp
            @foreach($productDistribution as $product => $count)
                @php
                    $pair = $swatchPairs[$pi % count($swatchPairs)];
                    $pi++;
                @endphp
                <div class="wds-swatch-row">
                    <span class="wds-swatch" style="background: repeating-linear-gradient(45deg, {{ $pair[0] }}, {{ $pair[0] }} 5px, {{ $pair[1] }} 5px, {{ $pair[1] }} 10px);"></span>
                    <span class="wds-swatch-name">{{ $product }}</span>
                    <span class="wds-swatch-count" style="color: {{ $pair[0] }};">{{ $count }}</span>
                </div>
            @endforeach
        </div>

        <!-- Revenue Trend -->
        <div class="wds-panel">
            <div class="wds-panel-head">
                <span class="wds-panel-mark" style="background: var(--clay);"></span>
                <h2 class="wds-panel-title">Tren Pendapatan &middot; 6 Bulan</h2>
            </div>
            @php
                $maxRevenue = max(array_values($revenueByMonth)) ?: 1;
            @endphp
            <div class="wds-bars">
                @foreach($revenueByMonth as $month => $revenue)
                    @php $height = ($revenue / $maxRevenue) * 100; @endphp
                    <div class="wds-bar-col">
                        <span class="wds-bar-amount">{{ number_format($revenue / 1000000, 1) }}jt</span>
                        <div class="wds-bar" style="height: {{ max($height, 2) }}%;"></div>
                        <span class="wds-bar-month">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @php
        $statusLabels = [
            'menunggu' => 'Menunggu', 'desain' => 'Desain', 'produksi' => 'Produksi',
            'bordir' => 'Bordir', 'finishing' => 'Finishing', 'selesai' => 'Selesai', 'diambil' => 'Diambil',
        ];
        $statusColors = [
            'menunggu' => '#8B9678', 'desain' => '#3A6B63', 'produksi' => '#B98A2E',
            'bordir' => '#A8462E', 'finishing' => '#C77F4A', 'selesai' => '#3E7A57', 'diambil' => '#22303F',
        ];
    @endphp

    {{-- Upcoming Orders --}}
    <div class="wds-panel mb-6">
        <div class="wds-panel-head">
            <span class="wds-panel-mark" style="background: var(--rust);"></span>
            <h2 class="wds-panel-title">Pesanan dengan Deadline Terdekat</h2>
        </div>

        @if($upcomingOrders->count() > 0)
            <div class="overflow-x-auto">
                <table class="wds-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Sisa Hari</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingOrders as $order)
                            @php
                                $color = $statusColors[$order->status] ?? '#5B6B78';
                                $daysLeft = $order->deadline->diffInDays(now(), false);
                            @endphp
                            <tr>
                                <td class="wds-code">{{ $order->kode_order }}</td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->product_type }}</td>
                                <td>{{ $order->deadline->format('d M Y') }}</td>
                                <td>
                                    <span class="wds-status">
                                        <span class="wds-dot" style="background: {{ $color }};"></span>
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td>
                                    @if($daysLeft < 0)
                                        <span style="color: var(--rust); font-weight: 600;">Terlambat {{ abs($daysLeft) }} hari</span>
                                    @else
                                        <span style="color: var(--ink-soft); font-weight: 500;">{{ $daysLeft }} hari</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="wds-empty">Tidak ada pesanan untuk ditampilkan.</p>
        @endif
    </div>

    {{-- Recent Orders --}}
    <div class="wds-panel">
        <div class="wds-panel-head">
            <span class="wds-panel-mark" style="background: var(--teal);"></span>
            <h2 class="wds-panel-title">Pesanan Terbaru</h2>
        </div>

        @if($recentOrders->count() > 0)
            <div class="overflow-x-auto">
                <table class="wds-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Tanggal Entry</th>
                            <th>Status</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            @php $color = $statusColors[$order->status] ?? '#5B6B78'; @endphp
                            <tr>
                                <td class="wds-code">{{ $order->kode_order }}</td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->product_type }}</td>
                                <td>{{ $order->quantity }} pcs</td>
                                <td>{{ $order->entry_date->format('d M Y') }}</td>
                                <td>
                                    <span class="wds-status">
                                        <span class="wds-dot" style="background: {{ $color }};"></span>
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td class="wds-money">
                                    @if($order->total_price)
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="wds-empty">Tidak ada pesanan untuk ditampilkan.</p>
        @endif
    </div>
</div>
@endsection