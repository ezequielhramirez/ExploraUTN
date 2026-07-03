@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center mb-6">
    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 mb-2">
        {{ $title }}
    </h1>
    <p class="text-sm text-gray-500 leading-relaxed">
        {{ $description }}
    </p>
</div>
