<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Usuarios lista</title>
</head>
<body>

    @foreach ($lista as $nombre)
        <h2>Usuario: {{$nombre}}</h2>
    @endforeach

    @foreach ($producto as $i =>$valor)
        <h3> {{ $i }} : {{$valor}}</h3>
    @endforeach

    <a href="{{route('Inicio')}}">Inicio</a>
</body>
</html>
