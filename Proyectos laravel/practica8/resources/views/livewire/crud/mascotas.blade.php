<div>
    <h5 class="text-center">CONTROL DE MASCOTAS</h5>

    <div style="display:flex; justify-content: center; gap:30px;">
        Nombre o Propietario <input type="text" wire:model="search" class="form-control" style="width: 500px;"/>
        <button class="btn btn-success" wire:click="Buscar">Buscar</button>
    </div>

    <div class="mt-2">
        @if($datos==null)
            <div class="alert alert-info text-center">
                No se encontraron productos.
            </div>
        @else
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha Nacimiento</th>
                        <th>Propietario</th>
                        <th>Raza</th>
                        <th>Color</th>
                        <th>Num Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datos as $item)
                        <tr>
                            <td>{{ $item->nombre }}</td>
                            <td>{{ $item->fecha_nacimiento }}</td>
                            <td>{{ $item->propietario }}</td>
                            <td>{{ $item->raza }}</td>
                            <td>{{ $item->color }}</td>
                            <td>{{ $item->num_registro }}</td>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 40px;">
                                    <button class="btn btn-success" wire:click="Editar({{ $item->id }})">Editar</button>
                                    <button class="btn btn-danger" wire:click="Borrar({{ $item->id }})">Borrar</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
