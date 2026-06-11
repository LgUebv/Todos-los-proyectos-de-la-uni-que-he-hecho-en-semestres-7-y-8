<div>
    <button wire:click="contar()">Me Gusta</button>
    {{ $veces }}

    <br>
    <br>
    <br>
    <br>

    Valor 1
    <input type="number" wire:model="valor1"><br>
    Valor 2
    <input type="number" wire:model="valor2"><br>
    <button wire:click="sumar()">Sumar</button>
    Total: {{ $resultado }}
    <br>
    <br>
    <br>
    <br>

    Calcular el area de un pentagono regular
    <br>
    Apotema:
    <input type="number" wire:model="apotema"><br>
    Lado:
    <input type="number" wire:model="lado"><br>
    <button wire:click="calcularArea()">Calcular Area</button>
    Area: {{ $area }}

</div>
