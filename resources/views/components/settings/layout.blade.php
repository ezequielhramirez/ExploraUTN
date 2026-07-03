<div class="flex items-start max-md:flex-col gap-8 lg:gap-12">
    {{-- Navegación lateral --}}
    <div class="w-full md:w-56 shrink-0">
        <nav class="flex flex-col space-y-1">
            <a href="{{ route('settings.profile') }}" wire:navigate
               class="px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('settings.profile') ? 'bg-blue-50 text-utn-blue shadow-[inset_3px_0_0_0_theme(colors.utn-blue-vivid)]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="flex items-center gap-3">
                    <i class="fas fa-user-circle w-4 text-center {{ request()->routeIs('settings.profile') ? 'text-utn-blue-vivid' : 'text-gray-400' }}" aria-hidden="true"></i>
                    Perfil
                </div>
            </a>
            
            <a href="{{ route('settings.password') }}" wire:navigate
               class="px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('settings.password') ? 'bg-blue-50 text-utn-blue shadow-[inset_3px_0_0_0_theme(colors.utn-blue-vivid)]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="flex items-center gap-3">
                    <i class="fas fa-lock w-4 text-center {{ request()->routeIs('settings.password') ? 'text-utn-blue-vivid' : 'text-gray-400' }}" aria-hidden="true"></i>
                    Contraseña
                </div>
            </a>
            
            <a href="{{ route('settings.appearance') }}" wire:navigate
               class="px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('settings.appearance') ? 'bg-blue-50 text-utn-blue shadow-[inset_3px_0_0_0_theme(colors.utn-blue-vivid)]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="flex items-center gap-3">
                    <i class="fas fa-palette w-4 text-center {{ request()->routeIs('settings.appearance') ? 'text-utn-blue-vivid' : 'text-gray-400' }}" aria-hidden="true"></i>
                    Apariencia
                </div>
            </a>
        </nav>
    </div>

    {{-- Separador móvil --}}
    <div class="md:hidden w-full h-px bg-gray-200 my-4"></div>

    {{-- Área de contenido --}}
    <div class="flex-1 w-full min-w-0">
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900">{{ $heading ?? '' }}</h2>
            @if(isset($subheading))
                <p class="mt-1 text-sm text-gray-500">{{ $subheading }}</p>
            @endif
        </div>

        <div class="w-full max-w-2xl space-y-8">
            {{ $slot }}
        </div>
    </div>
</div>
