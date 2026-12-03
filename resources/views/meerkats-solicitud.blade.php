@extends('meerkats-formulario')
@section('titulo', 'Solicitar servicio')
@section('contenido')
    <h1>Solicitar servicio</h1>
    @if (session('folio'))
        <p role="status">Solicitud registrada. Folio #{{ session('folio') }}.</p>
    @endif
    <form method="POST" action="{{ route('solicitud') }}">
        @csrf
        <p><label>Nombre del contacto <input name="nombre_contacto" value="{{ old('nombre_contacto') }}" required minlength="2" maxlength="254"></label></p>
        <p><label>Teléfono <input name="telefono_contacto" type="tel" inputmode="numeric" pattern="[0-9]{10}" value="{{ old('telefono_contacto') }}" required></label></p>
        <p><label>Punto de origen <textarea name="origen" required maxlength="1000">{{ old('origen') }}</textarea></label></p>
        <p><label>Zona
            <select name="id_zona" required>
                <option value="">Selecciona una zona</option>
                @foreach ($zonas as $zona)
                    <option value="{{ $zona->id_zona }}" @selected(old('id_zona') == $zona->id_zona)>{{ $zona->nombre_zona }} · ${{ number_format($zona->precio_base, 2) }}</option>
                @endforeach
            </select>
        </label></p>
        <p><label>Tipo de mandado
            <select name="id_tipo" required>
                <option value="">Selecciona un tipo</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id_tipo }}" @selected(old('id_tipo') == $tipo->id_tipo)>{{ $tipo->nombre_tipo }}</option>
                @endforeach
            </select>
        </label></p>
        <p><label>Forma de pago
            <select name="metodo_pago" required>
                <option @selected(old('metodo_pago') === 'Efectivo')>Efectivo</option>
                <option @selected(old('metodo_pago') === 'Transferencia')>Transferencia</option>
            </select>
        </label></p>
        <button class="boton boton-principal">Enviar solicitud</button>
    </form>
@endsection
