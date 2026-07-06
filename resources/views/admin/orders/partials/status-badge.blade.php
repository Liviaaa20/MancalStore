@props(['status'])

@php
    $statuses = [
        'menunggu' => ['class' => 'bg-gray-100 text-gray-800', 'label' => 'Menunggu'],
        'desain' => ['class' => 'bg-blue-100 text-blue-800', 'label' => 'Desain'],
        'produksi' => ['class' => 'bg-yellow-100 text-yellow-800', 'label' => 'Produksi'],
        'bordir' => ['class' => 'bg-purple-100 text-purple-800', 'label' => 'Bordir'],
        'finishing' => ['class' => 'bg-orange-100 text-orange-800', 'label' => 'Finishing'],
        'selesai' => ['class' => 'bg-green-100 text-green-800', 'label' => 'Selesai'],
        'diambil' => ['class' => 'bg-teal-100 text-teal-800', 'label' => 'Diambil'],
    ];
    $statusData = $statuses[$status] ?? $statuses['menunggu'];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusData['class'] }}">
    {{ $statusData['label'] }}
</span>
