@extends('layouts.app')

@section('title', $publicacion->Titulo . ' - The Chosen Car')

@section('content')
    <p>
        <a href="{{ route('catalogo.index') }}">← Volver al catálogo</a>
    </p>

    <hr>

    <!-- Encabezado y Compra -->
    <div>
        <small>Publicación #{{ $publicacion->PublicacionID }}</small>
        <h1>{{ $publicacion->Titulo }}</h1>

        <p>
            <strong>Precio de contado:</strong>
            ${{ number_format($publicacion->PrecioPublicado, 2) }}
        </p>

        @if($publicacion->Estado === 'activa')
            @auth
                @if(auth()->id() !== $publicacion->vehiculo->VendedorID)
                    <p>
                        <a href="{{ route('compras.create', $publicacion->PublicacionID) }}">Iniciar Compra</a>
                    </p>
                @else
                    <p>Este vehículo te pertenece.</p>
                @endif

                <form action="{{ route('favoritos.toggle', $publicacion->VehiculoID) }}" method="POST">
                    @csrf
                    <button type="submit">
                        {{ $esFavorito ? '♥ Guardado en Favoritos' : '♡ Guardar en Favoritos' }}
                    </button>
                </form>
            @else
                <p>
                    <a href="{{ route('login') }}">Inicia sesión para comprar</a>
                </p>
            @endauth
        @else
            <p><strong>Estado:</strong> Vehículo {{ $publicacion->Estado }}</p>
        @endif

        <p>
            <strong>Vendedor registrado:</strong>
            {{ $publicacion->vehiculo->vendedor->Nombre }} {{ $publicacion->vehiculo->vendedor->Apellidos }}<br>
            <small>Miembro desde {{ \Carbon\Carbon::parse($publicacion->vehiculo->vendedor->FechaRegistro)->format('M Y') }}</small>
        </p>
    </div>

    <hr>

    <!-- Galería de Imágenes -->
    @php
        $fotosVehiculo = $publicacion->vehiculo->imagenes->where('Tipo', 'vehiculo');
        $primeraFoto = $fotosVehiculo->first() ? asset('storage/' . $fotosVehiculo->first()->URL) : 'https://via.placeholder.com/800x450?text=Sin+Imagen';
    @endphp

    <div>
        <h2>Imágenes del Vehículo</h2>
        <img id="foto-principal" src="{{ $primeraFoto }}" alt="{{ $publicacion->Titulo }}" width="600">

        @if($fotosVehiculo->count() > 1)
            <div>
                <p>Otras fotos:</p>
                @foreach($fotosVehiculo as $img)
                    <a href="{{ asset('storage/' . $img->URL) }}" onclick="document.getElementById('foto-principal').src = this.href; return false;">
                        <img src="{{ asset('storage/' . $img->URL) }}" alt="Miniatura del vehículo" width="120">
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <hr>

    <!-- Especificaciones Técnicas -->
    <div>
        <h2>Especificaciones Técnicas</h2>
        <ul>
            <li><strong>Marca y Modelo:</strong> {{ $publicacion->vehiculo->modelo->marca->Nombre }} {{ $publicacion->vehiculo->modelo->Nombre }}</li>
            <li><strong>Año:</strong> {{ $publicacion->vehiculo->Anio }}</li>
            <li><strong>Kilometraje:</strong> {{ number_format($publicacion->vehiculo->Kilometraje) }} km</li>
            <li><strong>Transmisión:</strong> {{ ucfirst($publicacion->vehiculo->Transmision ?? 'No especificado') }}</li>
            <li><strong>Combustible:</strong> {{ ucfirst($publicacion->vehiculo->Combustible ?? 'No especificado') }}</li>
            <li><strong>Color:</strong> {{ ucfirst($publicacion->vehiculo->Color ?? 'No especificado') }}</li>
            <li><strong>Número de Serie (VIN):</strong> <code>{{ $publicacion->vehiculo->VIN ?? 'Protegido' }}</code></li>
        </ul>

        <h3>Descripción del Vendedor</h3>
        <p>{!! nl2br(e($publicacion->Descripcion ?? $publicacion->vehiculo->Descripcion)) !!}</p>
    </div>

    <hr>

    <!-- Certificado e Inspección Mecánica -->
    @php
        $ultimaInspeccion = $publicacion->vehiculo->inspecciones->where('Resultado', 'aprobado')->last();
    @endphp

    @if($ultimaInspeccion && $ultimaInspeccion->certificado)
        <div>
            <h2>Vehículo Inspeccionado y Certificado</h2>
            <p><strong>Certificado #{{ $ultimaInspeccion->certificado->Codigo }}</strong></p>
            <p>
                Evaluado por: {{ $ultimaInspeccion->mecanico->usuario->Nombre }} {{ $ultimaInspeccion->mecanico->usuario->Apellidos }}
                (Cert. {{ $ultimaInspeccion->mecanico->NumeroCertificacion }})
            </p>
            <p>
                Kilometraje al inspeccionar: {{ number_format($ultimaInspeccion->KilometrajeInspeccion) }} km |
                Válido hasta: {{ $ultimaInspeccion->certificado->FechaVencimiento ?? 'N/A' }}
            </p>

            @if($ultimaInspeccion->certificado->DocumentoURL)
                <p>
                    <a href="{{ asset('storage/' . $ultimaInspeccion->certificado->DocumentoURL) }}" target="_blank">
                        Descargar PDF
                    </a>
                </p>
            @endif

            @if($ultimaInspeccion->Observaciones)
                <p><strong>Notas del mecánico:</strong> {{ $ultimaInspeccion->Observaciones }}</p>
            @endif
        </div>
    @endif
@endsection
