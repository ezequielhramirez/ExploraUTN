@props([
    'show' => false,
    'title',
    'closeAction' => 'closeModal',
    'labelledBy' => null,
    'maxWidth' => 'md',
])

@php
    $maxWidthClass = [
        'sm'  => 'max-w-sm',
        'md'  => 'max-w-md',
        'lg'  => 'max-w-lg',
        'xl'  => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ][$maxWidth] ?? 'max-w-md';

    $titleId = $labelledBy ?? 'modal-title-' . uniqid();
@endphp

@if ($show)
    <div
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto
               px-4 py-10 bg-gray-950/50 backdrop-blur-sm animate-fade-in"
        wire:click.self="{{ $closeAction }}"
        role="presentation"
    >
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $titleId }}"
            class="relative w-full {{ $maxWidthClass }} max-h-[88vh] overflow-y-auto
                   rounded-2xl bg-white
                   shadow-[0_24px_48px_-12px_rgba(0,0,0,0.18),0_0_0_1px_rgba(0,0,0,0.05)]
                   animate-scale-in origin-top"
        >
            {{-- Header del modal --}}
            <div class="flex items-center justify-between border-b border-gray-100
                        px-6 py-4 sticky top-0 bg-white z-10 rounded-t-2xl">
                <h3 id="{{ $titleId }}" class="text-base font-bold text-gray-900">{{ $title }}</h3>
                <button
                    type="button"
                    wire:click="{{ $closeAction }}"
                    aria-label="Cerrar"
                    class="flex h-8 w-8 items-center justify-center rounded-lg
                           text-gray-400 hover:bg-gray-100 hover:text-gray-600
                           transition-colors duration-150"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{ $slot }}
        </div>
    </div>
@endif
