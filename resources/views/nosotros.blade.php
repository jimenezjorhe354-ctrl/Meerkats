
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meerkats | Nosotros</title>
    <link rel="stylesheet" href="{{ asset('css/colores.css') }}">
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
    <link rel="stylesheet" href="{{ asset('css/publico/nosotros.css') }}">
</head>
<body class="pagina-nosotros">
    @include('menu')
    <main class="quienes-somos-page">
        <div class="contenedor">
            <div class="nosotros-presentacion">
                <h1>Conoce al equipo detrás de Meerkats</h1>
                <p>Somos un grupo de estudiantes apasionados por la tecnología y el desarrollo de soluciones que facilitan la vida de las personas. Trabajamos juntos para conectar usuarios con repartidores locales de forma rápida, segura y confiable.</p>
                <a href="{{ route('inicio') }}">Volver al inicio</a>
            </div>
        </div>
    </main>
</body>
</html>
