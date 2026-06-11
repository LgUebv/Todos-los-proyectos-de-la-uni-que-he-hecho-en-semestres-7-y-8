{{-- solo ira el contenedor del archivo, para la logica es en app/Livewire/Convertidor.php --}}
<div style="background-color: #0d0d0d; color: #fff; padding: 30px; border-radius: 15px; border: 2px solid #ff00ff; box-shadow: 0 0 20px #ff00ff; font-family: 'Courier New', Courier, monospace;">
    <h1 style="text-align: center; color: #00f2ff; text-shadow: 0 0 10px #00f2ff; text-transform: uppercase;">
        Convertidor chido
    </h1>
    <h3 style="text-align: center; color: #00f2ff; text-shadow: 0 0 10px #00f2ff; text-transform: uppercase;">
        By Cocobongos dev B)
    </h3>

    <div style="display: flex; justify-content: space-around; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        @php
            $opciones = [
                'cm_mts' => 'Cm a Mts',
                'lt_gal' => 'Lt a Gal',
                'yd_mts' => 'Yd a Mts',
                'in_cm'  => 'In a Cm',
                'oz_ml'  => 'Oz a Ml'
            ];
        @endphp

        @foreach($opciones as $key => $label)
            <button
                wire:click="$set('tipo', '{{ $key }}')"
                style="padding: 10px 15px; cursor: pointer; border: 1px solid #00f2ff; background: {{ $tipo == $key ? '#00f2ff' : 'transparent' }}; color: {{ $tipo == $key ? '#000' : '#00f2ff' }}; font-weight: bold; transition: 0.3s; text-transform: uppercase;"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div style="text-align: center; background: #1a1a1a; padding: 20px; border-radius: 10px;">
        <p style="margin-bottom: 10px; color: #ff00ff;">MODO SELECCIONADO: <span style="text-decoration: underline;">{{ strtoupper($tipo) }}</span></p>

        <input
            type="number"
            wire:model.live="cantidad"
            placeholder="Ingresa valor..."
            style="width: 80%; padding: 15px; font-size: 1.2rem; background: #000; color: #00f2ff; border: 1px solid #00f2ff; text-align: center; outline: none;"
        >

        <div style="margin-top: 30px;">
            <p style="font-size: 0.9rem; color: #888;">RESULTADO FINAL:</p>
            <h2 style="font-size: 3rem; margin: 0; color: #00f2ff; text-shadow: 0 0 15px #00f2ff;">
                {{ number_format($resultado, 4) }}
            </h2>
        </div>
    </div>
</div>
