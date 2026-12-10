{{-- resources/views/vehiculos/index.blade.php --}}
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehículos — The Chosen Car</title>
</head>
<body>
<h1>Catálogo de vehículos</h1>

@forelse ($vehiculos as $vehiculo)
    <article class="vehiculo-card">
        <h2>
            {{ $vehiculo->modelo?->marca?->Nombre ?? 'Marca' }}
            {{ $vehiculo->modelo?->Nombre ?? 'Modelo' }}
            ({{ $vehiculo->Anio }})
        </h2>

        <p><strong>Precio:</strong> ${{ number_format((float) $vehiculo->Precio, 2) }}</p>
        <p><strong>Kilometraje:</strong> {{ number_format($vehiculo->Kilometraje) }} km</p>
        <p><strong>Transmisión:</strong> {{ $vehiculo->Transmision ?? 'No especificada' }}</p>
        <p><strong>Combustible:</strong> {{ $vehiculo->Combustible ?? 'No especificado' }}</p>
        <p><strong>Estado:</strong> {{ str_replace('_', ' ', $vehiculo->Estado) }}</p>

        @if ($vehiculo->Descripcion)
            <p>{{ $vehiculo->Descripcion }}</p>
        @endif
    </article>
@empty
    <p>No hay vehículos registrados todavía.</p>
@endforelse
</body>
</html>
