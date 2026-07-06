@props(['order'])

@php
    $steps = [
        'menunggu' => 'Menunggu',
        'desain' => 'Desain',
        'produksi' => 'Produksi',
        'bordir' => 'Bordir',
        'finishing' => 'Finishing',
        'selesai' => 'Selesai',
        'diambil' => 'Diambil',
    ];
    $statusKeys = array_keys($steps);
    $currentIndex = array_search($order->status, $statusKeys, true);
@endphp

<div class="overflow-x-auto py-4">
    <div class="flex items-center gap-4 min-w-max">
        @foreach($steps as $key => $label)
            @php
                $stepIndex = array_search($key, $statusKeys, true);
                $completed = $stepIndex <= $currentIndex;
                $active = $stepIndex === $currentIndex;
                $bgClass = $completed ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-600';
                $ringClass = $active ? 'ring ring-indigo-300' : '';
            @endphp
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $bgClass }} {{ $ringClass }} font-bold">
                    {{ $stepIndex + 1 }}
                </div>
                <div>
                    <p class="text-sm font-semibold {{ $completed ? 'text-gray-900' : 'text-gray-500' }}">
                        {{ $label }}
                    </p>
                    @if($active)
                        <p class="text-xs text-indigo-600">Sedang aktif</p>
                    @endif
                </div>
            </div>
            @if (! $loop->last)
                <div class="w-16 h-0.5 bg-gray-300"></div>
            @endif
        @endforeach
    </div>
</div>
