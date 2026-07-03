@props(['href', 'color' => 'blue', 'title', 'description'])

@php
    $palette = [
        'blue'   => [
            'bg'    => 'bg-blue-50',
            'text'  => 'text-utn-blue',
            'hover' => 'group-hover:bg-gradient-to-br group-hover:from-utn-blue-vivid group-hover:to-utn-blue group-hover:text-white group-hover:shadow-[0_4px_12px_rgba(30,58,138,0.25)]',
        ],
        'green'  => [
            'bg'    => 'bg-emerald-50',
            'text'  => 'text-emerald-600',
            'hover' => 'group-hover:bg-gradient-to-br group-hover:from-emerald-400 group-hover:to-emerald-600 group-hover:text-white group-hover:shadow-[0_4px_12px_rgba(16,185,129,0.25)]',
        ],
        'purple' => [
            'bg'    => 'bg-violet-50',
            'text'  => 'text-violet-600',
            'hover' => 'group-hover:bg-gradient-to-br group-hover:from-violet-400 group-hover:to-violet-600 group-hover:text-white group-hover:shadow-[0_4px_12px_rgba(139,92,246,0.25)]',
        ],
    ];
    $c = $palette[$color] ?? $palette['blue'];
@endphp

<a href="{{ $href }}"
   class="group flex items-center gap-4 p-4 bg-gray-50/50 rounded-xl border border-gray-100 hover:bg-white hover:border-gray-200 hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-200 ease-out">
    <div class="p-2.5 {{ $c['bg'] }} {{ $c['text'] }} {{ $c['hover'] }}
                rounded-xl shrink-0 transition-all duration-200"
         aria-hidden="true">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            {{ $icon }}
        </svg>
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-semibold text-gray-900 truncate group-hover:text-gray-900">{{ $title }}</p>
        <p class="text-xs text-gray-500 truncate mt-0.5">{{ $description }}</p>
    </div>
    <div class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-100
                group-hover:bg-gray-200 transition-all duration-200 shrink-0">
        <i class="fas fa-chevron-right text-[9px] text-gray-400 group-hover:text-gray-600
                  group-hover:translate-x-0.5 transition-all duration-200"
           aria-hidden="true"></i>
    </div>
</a>
