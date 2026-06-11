<div>
    <h1>DATOS DE PROVEEDORES</h1>
    <table>
        <thead>
            <tr>
                <th>Clave</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datos as $dato)
                <tr>
                    <td>{{ $dato['clave'] }}</td>
                    <td>{{ $dato['nombre'] }}</td>
                </tr>
            @endforeach
        </tbody>

    </table>
</div>

