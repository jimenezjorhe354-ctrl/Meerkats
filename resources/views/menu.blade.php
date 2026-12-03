<nav class="contenedor" aria-label="Navegación principal">
    <div class="inicio-botones" style="display:flex; flex-wrap:wrap; gap:12px; padding:16px 0;">
        <a class="boton boton-principal" href="{{ route('inicio') }}">Inicio</a>
        <a class="boton boton-principal" href="{{ route('nosotros') }}">Nosotros</a>
        <a class="boton boton-principal" href="{{ route('contacto') }}">Contacto</a>
        <a class="boton boton-principal" href="{{ route('zonas') }}">Zonas</a>
        @auth
            @if ((int) auth()->user()->bandera === 0)
            <a class="boton boton-principal" href="{{ route('solicitud') }}">Solicitar servicio</a>
            @endif
            <form method="POST" action="{{ route('salir') }}">
                @csrf
                <button class="boton boton-principal">Cerrar sesión</button>
            </form>
        @else
            <a class="boton boton-principal" href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>
</nav>
