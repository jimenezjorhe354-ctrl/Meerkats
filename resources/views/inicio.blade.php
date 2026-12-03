<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meerkats | Inicio</title>
    <link rel="stylesheet" href="{{ asset('css/colores.css') }}">
    <link rel="stylesheet" href="{{ asset('css/general.css') }}">
    <link rel="stylesheet" href="{{ asset('css/publico/inicio.css') }}">
</head>
<body>
    @include('menu')
    <main class="inicio-page">
        <div class="contenedor">
            <div class="inicio-hero">
                <div class="inicio-texto">
                    <h1>Tu mandado,<br>en buenas manos.</h1>
                    <p>Encuentra repartidores locales y solicita tu servicio de forma rápida y sencilla.</p>

                    <div class="inicio-botones">
                        <a class="boton boton-principal" href="{{ route('nosotros') }}">Nosotros</a>
                    </div>
                </div>

                <div class="inicio-logo">
                    <img src="{{ asset('img/logo/meerkats-simbolo.png') }}" alt="Símbolo de Meerkats">
                    <strong class="nombre-marca">Meer<span>kats</span></strong>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
