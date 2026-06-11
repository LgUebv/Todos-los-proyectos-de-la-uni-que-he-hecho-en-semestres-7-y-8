<div class="p-6">
    <h2 class="text-xl font-bold mb-4 justify-center">Personas Registradas</h2>

    <div class="mt-2">
        @if($personas->isEmpty())
            <p class="text-gray-500">No hay personas registradas.</p>
        @else
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Edad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($personas as $persona)
                        <tr>
                            <td>{{ $persona->nombre }}</td>
                            <td>{{ $persona->edad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
