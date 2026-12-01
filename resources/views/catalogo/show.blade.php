@extends('layouts.app')

@section('title', $publicacion->Titulo . ' - The Chosen Car')

@section('content')
    <div class="mb-4">
        <a href="{{ route('catalogo.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
            ← Volver al catálogo
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Columna Izquierda (2/3): Galería, Descripción e Inspección -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Galería de Imágenes (Tabla: imagenes -> Tipo = 'vehiculo') -->
            @php
                $fotosVehiculo = $publicacion->vehiculo->imagenes->where('Tipo', 'vehiculo');
                $primeraFoto = $fotosVehiculo->first() ? asset('storage/' . $fotosVehiculo->first()->URL) : 'https://via.placeholder.com/800x450?text=Sin+Imagen';
            @endphp

            <div x-data="{ imagenActiva: '{{ $primeraFoto }}' }" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                <div class="h-96 bg-gray-100 rounded-lg overflow-hidden mb-4">
                    <img :src="imagenActiva" alt="{{ $publicacion->Titulo }}" class="w-full h-full object-cover">
                </div>

                @if($fotosVehiculo->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-2">
                        @foreach($fotosVehiculo as $img)
                            <button type="button"
                                    @click="imagenActiva = '{{ asset('storage/' . $img->URL) }}'"
                                    class="w-20 h-16 flex-shrink-0 rounded border-2 overflow-hidden focus:outline-none"
                                    :class="imagenActiva === '{{ asset('storage/' . $img->URL) }}' ? 'border-amber-500' : 'border-transparent'">
                                <img src="{{ asset('storage/' . $img->URL) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Ficha Técnica (Tabla: vehiculos) -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Especificaciones Técnicas</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 block">Marca y Modelo</span>
                        <span class="font-semibold">{{ $publicacion->vehiculo->modelo->marca->Nombre }} {{ $publicacion->vehiculo->modelo->Nombre }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Año</span>
                        <span class="font-semibold">{{ $publicacion->vehiculo->Anio }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Kilometraje</span>
                        <span class="font-semibold">{{ number_format($publicacion->vehiculo->Kilometraje) }} km</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Transmisión</span>
                        <span class="font-semibold capitalize">{{ $publicacion->vehiculo->Transmision ?? 'No especificado' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Combustible</span>
                        <span class="font-semibold capitalize">{{ $publicacion->vehiculo->Combustible ?? 'No especificado' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Color</span>
                        <span class="font-semibold capitalize">{{ $publicacion->vehiculo->Color ?? 'No especificado' }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <span class="text-gray-500 block">Número de Serie (VIN)</span>
                        <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $publicacion->vehiculo->VIN ?? 'Protegido' }}</span>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Descripción del Vendedor</h3>
                    <p class="text-gray-600 text-sm whitespace-pre-line">{{ $publicacion->Descripcion ?? $publicacion->vehiculo->Descripcion }}</p>
                </div>
            </div>

            <!-- Certificado e Inspección Mecánica (Tablas: inspecciones, certificados, mecanicos) -->
            @php
                $ultimaInspeccion = $publicacion->vehiculo->inspecciones->where('Resultado', 'aprobado')->last();
            @endphp

            @if($ultimaInspeccion && $ultimaInspeccion->certificado)
                <div class="bg-emerald-50 border border-emerald-200 p-6 rounded-lg">
                    <div class="flex items-start justify-between">
                        <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mb-2">
                            ✓ Vehículo Inspeccionado y Certificado
                        </span>
                            <h3 class="text-lg font-bold text-emerald-950">Certificado #{{ $ultimaInspeccion->certificado->Codigo }}</h3>
                            <p class="text-sm text-emerald-800 mt-1">
                                Evaluado por: <strong>{{ $ultimaInspeccion->mecanico->usuario->Nombre }} {{ $ultimaInspeccion->mecanico->usuario->Apellidos }}</strong>
                                (Cert. {{ $ultimaInspeccion->mecanico->NumeroCertificacion }})
                            </p>
                            <p class="text-xs text-emerald-700 mt-1">
                                Kilometraje al inspeccionar: {{ number_format($ultimaInspeccion->KilometrajeInspeccion) }} km |
                                Válido hasta: {{ $ultimaInspeccion->certificado->FechaVencimiento ?? 'N/A' }}
                            </p>
                        </div>

                        @if($ultimaInspeccion->certificado->DocumentoURL)
                            <a href="{{ asset('storage/' . $ultimaInspeccion->certificado->DocumentoURL) }}" target="_blank"
                               class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-4 py-2 rounded shadow">
                                Descargar PDF
                            </a>
                        @endif
                    </div>

                    @if($ultimaInspeccion->Observaciones)
                        <div class="mt-4 pt-3 border-t border-emerald-200 text-sm text-emerald-900">
                            <span class="font-semibold">Notas del mecánico:</span> {{ $ultimaInspeccion->Observaciones }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Columna Derecha (1/3): Caja de Compra y Acciones -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 sticky top-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">
                Publicación #{{ $publicacion->PublicacionID }}
            </span>
                <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $publicacion->Titulo }}</h1>

                <div class="my-6 pb-6 border-b border-gray-100">
                    <span class="text-sm text-gray-500 block">Precio de contado</span>
                    <span class="text-3xl font-extrabold text-slate-900">
                    ${{ number_format($publicacion->PrecioPublicado, 2) }}
                </span>
                </div>

                <!-- Acciones de Compra -->
                @if($publicacion->Estado === 'activa')
                    @auth
                        @if(auth()->id() !== $publicacion->vehiculo->VendedorID)
                            <a href="{{ route('compras.create', $publicacion->PublicacionID) }}"
                               class="block w-full text-center bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold py-3 px-4 rounded-lg shadow transition mb-3">
                                Iniciar Compra
                            </a>
                        @else
                            <div class="bg-blue-50 text-blue-800 text-sm p-3 rounded text-center mb-3">
                                Este vehículo te pertenece.
                            </div>
                        @endif

                        <!-- Botón Favoritos -->
                        <form action="{{ route('favoritos.toggle', $publicacion->VehiculoID) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-2.5 px-4 rounded-lg text-sm flex items-center justify-center gap-2">
                                <span class="{{ $esFavorito ? 'text-red-500' : 'text-gray-400' }}">♥</span>
                                <span>{{ $esFavorito ? 'Guardado en Favoritos' : 'Guardar en Favoritos' }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-4 rounded-lg">
                            Inicia sesión para comprar
                        </a>
                    @endauth
                @else
                    <div class="bg-gray-100 text-gray-600 font-semibold p-3 rounded text-center uppercase text-sm">
                        Vehículo {{ $publicacion->Estado }}
                    </div>
                @endif

                <!-- Info del Vendedor (Tabla: usuarios) -->
                <div class="mt-6 pt-6 border-t border-gray-100 text-sm">
                    <span class="text-gray-500 block mb-1">Vendedor registrado</span>
                    <p class="font-semibold text-gray-900">
                        {{ $publicacion->vehiculo->vendedor->Nombre }} {{ $publicacion->vehiculo->vendedor->Apellidos }}
                    </p>
                    <p class="text-xs text-gray-500">
                        Miembro desde {{ \Carbon\Carbon::parse($publicacion->vehiculo->vendedor->FechaRegistro)->format('M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
