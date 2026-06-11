<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @livewireStyles
</head>
<body>
    <marquee behavior="scroll" direction="left">Bienvenido a mi sitio web</marquee>
    <h1> Mi sitio</h1>
    <div>
        Nombre
        <input type="text"><br>
        Likes Obtenidos
        @livewire('contador')
    </div>
    @livewireScripts
</body>
</html>
