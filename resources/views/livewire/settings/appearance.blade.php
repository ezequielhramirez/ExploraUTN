<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.dashboard')] class extends Component {
    //
}; ?>

<section class="w-full">
    <x-settings.layout heading="Apariencia" subheading="Actualiza la apariencia visual de tu cuenta">
        <div class="card p-6 md:p-8">
            <div class="mb-6">
                <p class="text-sm font-medium text-gray-700 mb-4">Tema de color</p>
                <div class="flex flex-col sm:flex-row gap-4" x-data="{ appearance: localStorage.getItem('theme') || 'system' }">
                    
                    <label class="relative flex cursor-pointer rounded-xl border bg-white p-4 shadow-sm focus:outline-none"
                           :class="appearance === 'light' ? 'border-utn-blue ring-1 ring-utn-blue' : 'border-gray-200'">
                        <input type="radio" name="appearance" value="light" class="sr-only" 
                               x-model="appearance" 
                               @change="localStorage.setItem('theme', 'light'); document.documentElement.classList.remove('dark')">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900 mb-1">
                                    <i class="fas fa-sun text-yellow-500 mr-1.5" aria-hidden="true"></i> Claro
                                </span>
                                <span class="mt-1 flex items-center text-xs text-gray-500">Siempre usar tema claro</span>
                            </span>
                        </span>
                        <i class="fas fa-check-circle text-utn-blue text-lg" aria-hidden="true" x-show="appearance === 'light'"></i>
                    </label>

                    <label class="relative flex cursor-pointer rounded-xl border bg-white p-4 shadow-sm focus:outline-none"
                           :class="appearance === 'dark' ? 'border-utn-blue ring-1 ring-utn-blue' : 'border-gray-200'">
                        <input type="radio" name="appearance" value="dark" class="sr-only" 
                               x-model="appearance"
                               @change="localStorage.setItem('theme', 'dark'); document.documentElement.classList.add('dark')">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900 mb-1">
                                    <i class="fas fa-moon text-indigo-500 mr-1.5" aria-hidden="true"></i> Oscuro
                                </span>
                                <span class="mt-1 flex items-center text-xs text-gray-500">Siempre usar tema oscuro</span>
                            </span>
                        </span>
                        <i class="fas fa-check-circle text-utn-blue text-lg" aria-hidden="true" x-show="appearance === 'dark'" style="display: none;"></i>
                    </label>

                    <label class="relative flex cursor-pointer rounded-xl border bg-white p-4 shadow-sm focus:outline-none"
                           :class="appearance === 'system' ? 'border-utn-blue ring-1 ring-utn-blue' : 'border-gray-200'">
                        <input type="radio" name="appearance" value="system" class="sr-only" 
                               x-model="appearance"
                               @change="localStorage.setItem('theme', 'system'); if(window.matchMedia('(prefers-color-scheme: dark)').matches) { document.documentElement.classList.add('dark'); } else { document.documentElement.classList.remove('dark'); }">
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900 mb-1">
                                    <i class="fas fa-computer-desktop text-gray-400 mr-1.5" aria-hidden="true"></i> Sistema
                                </span>
                                <span class="mt-1 flex items-center text-xs text-gray-500">Adaptarse al sistema</span>
                            </span>
                        </span>
                        <i class="fas fa-check-circle text-utn-blue text-lg" aria-hidden="true" x-show="appearance === 'system'" style="display: none;"></i>
                    </label>

                </div>
            </div>
            
            <div class="rounded-xl bg-blue-50/50 p-4 border border-blue-100 flex items-start gap-3">
                <i class="fas fa-info-circle text-utn-blue mt-0.5" aria-hidden="true"></i>
                <p class="text-xs text-blue-800 leading-relaxed">
                    El tema oscuro podría no estar disponible en todas las vistas de la plataforma todavía. Estamos trabajando para dar soporte completo pronto.
                </p>
            </div>
        </div>
    </x-settings.layout>
</section>
