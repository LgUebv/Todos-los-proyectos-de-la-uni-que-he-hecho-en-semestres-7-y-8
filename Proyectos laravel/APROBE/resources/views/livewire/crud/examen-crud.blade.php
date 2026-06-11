<div>
    <h1 class="text-center">Examenes</h1>


    <div style="display:flex; justify-content: center; gap:30px;">
        Materia, Periodo, Calificación o Profesor <input type="text" wire:model="search" class="form-control" style="width: 500px;"/>
        <button class="btn btn-success" wire:click="Buscar">Buscar</button>
    </div>


    <div class="mt-2">
        @if($datos==null)
            <p class="text-center">No se encontraron resultados.</p>
        @else
            <table class= "table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Periodo</th>
                        <th>Calificación</th>
                        <th>Profesor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datos as $dato)
                        <tr>
                            <td>{{ $dato->materia }}</td>
                            <td>{{ $dato->periodo }}</td>
                            <td>{{ $dato->calificacion }}</td>
                            <td>{{ $dato->profesor }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
