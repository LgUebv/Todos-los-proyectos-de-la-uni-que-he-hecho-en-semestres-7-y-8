<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokecards</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold mb-8 text-center">Pokecards</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($pokemons as $pokemon)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="{{ $pokemon['image'] }}" alt="{{ $pokemon['name'] }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2 capitalize">{{ $pokemon['name'] }}</h2>
                        <p class="text-gray-600 mb-2">Tipos: {{ implode(', ', $pokemon['types']) }}</p>
                        <p class="text-gray-600">Altura: {{ $pokemon['height'] / 10 }} m</p>
                        <p class="text-gray-600">Peso: {{ $pokemon['weight'] / 10 }} kg</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
