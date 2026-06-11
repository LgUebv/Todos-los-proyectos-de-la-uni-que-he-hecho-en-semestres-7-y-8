<div class="p-6">
    <div class="mb-4">
        <label>Nombre:</label>
        <input type="text" wire:model="nombre" class="border p-2 w-full text-black">
    </div>

    <div class="mb-4">
        <label>Edad:</label>
        <input type="number" wire:model="edad" class="border p-2 w-full text-black">
    </div>

    <button wire:click="crearPersona" class="bg-blue-600 text-white px-4 py-2 rounded">
        Registrar y Notificar
    </button>
</div>
