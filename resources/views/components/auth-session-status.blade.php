@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert-success !mb-4 !py-2.5 !text-xs']) }}>
        <i class="fas fa-check-circle shrink-0" aria-hidden="true"></i>
        <span>{{ $status }}</span>
    </div>
@endif
