<x-app-layout>
{{-- solo cambio el @livewire al nombre de mi archivo generado con php artisan make:livewire convertidor --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-center">
                @livewire('convertidor')
            </div>
        </div>
    </div>
</x-app-layout>
