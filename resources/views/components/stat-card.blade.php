@props(['color' => 'blue', 'label', 'value'])

@php
    $palette = [
        'blue'   => [
            'icon_bg'  => 'bg-gradient-to-br from-utn-blue-vivid to-utn-blue',
            'ring'     => 'ring-blue-200/40',
            'bar'      => 'from-utn-blue-vivid to-utn-blue',
            'accent'   => 'text-utn-blue',
        ],
        'green'  => [
            'icon_bg'  => 'bg-gradient-to-br from-emerald-400 to-emerald-600',
            'ring'     => 'ring-emerald-200/40',
            'bar'      => 'from-emerald-400 to-emerald-600',
            'accent'   => 'text-emerald-600',
        ],
        'purple' => [
            'icon_bg'  => 'bg-gradient-to-br from-violet-400 to-violet-600',
            'ring'     => 'ring-violet-200/40',
            'bar'      => 'from-violet-400 to-violet-600',
            'accent'   => 'text-violet-600',
        ],
    ];
    $c = $palette[$color] ?? $palette['blue'];
@endphp

<div class="card card-hover p-6 group animate-fade-in-up">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-gray-400 mb-3">{{ $label }}</p>
            <p class="text-3xl font-extrabold text-gray-900 leading-none tabular-nums tracking-tight">{{ $value }}</p>
        </div>
        <div class="p-3 {{ $c['icon_bg'] }} rounded-xl shrink-0
                    shadow-[0_4px_12px_rgba(0,0,0,0.12)]
                    ring-4 {{ $c['ring'] }}
                    group-hover:scale-110 group-hover:shadow-[0_6px_16px_rgba(0,0,0,0.16)]
                    transition-all duration-200"
             aria-hidden="true">
            {{ $icon }}
        </div>
    </div>
    {{-- Barra decorativa inferior --}}
    <div class="mt-5 h-1 w-full rounded-full bg-gray-100 overflow-hidden">
        <div class="h-full w-2/3 rounded-full bg-gradient-to-r {{ $c['bar'] }} opacity-60"></div>
    </div>
</div>
