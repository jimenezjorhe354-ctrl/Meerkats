<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meerkats | Zonas</title>
    <link rel="stylesheet" href="{{ asset('css/colores.css') }}">
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
</head>
<body>
    @include('menu')

    <main class="contenedor">
        <h1>Zonas de servicio</h1>

        <ul>
            @forelse ($zonas as $zona)
                <li>
                    <strong>{{ $zona->nombre_zona }}</strong>
                    · Precio base: ${{ number_format($zona->precio_base, 2) }}
                </li>
            @empty
                <li>Aún no hay zonas registradas.</li>
            @endforelse
        </ul>
    </main>
</body>
</html>