@extends('layouts.app')

@section('title', 'Catálogo de Autos Certificados')

@section('content')
    <div class="flex flex-col md:flex-row gap-8">

        <!-- Barra Lateral de Filtros -->
        <aside class="w-full md:w-1/4 bg-white p-6 rounded-lg shadow-sm border border-gray-200 h-fit">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Filtrar Vehículos</h2>

            <form action="{{ route('catalogo.index') }}" method="GET" class="space-y-4">
                <!-- Búsqueda por texto (Titulo / Descripcion) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ej. Civic, SUV, Sedán..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                </div>

                <!-- Filtro Marca (Tabla: marcas) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                    <select name="marca_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                        <option value="">Todas las marcas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->MarcaID }}" {{ request('marca_id') == $marca->MarcaID ? 'selected' : '' }}>
                                {{ $marca->Nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro Transmisión (CK_Vehiculos_Transmision) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transmisión</label>
                    <select name="transmision" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                        <option value="">Cualquiera</option>
                        <option value="automatica" {{ request('transmision') == 'automatica' ? 'selected' : '' }}>Automática</option>
                        <option value="manual" {{ request('transmision') == 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                </div>

                <!-- Filtro Combustible (CK_Vehiculos_Combustible) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Combustible</label>
                    <select name="combustible" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                        <option value="">Cualquiera</option>
                        <option value="gasolina" {{ request('combustible') == 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                        <option value="diesel" {{ request('combustible') == 'diesel' ? 'selected' : '' }}>Diésel</option>
                        <option value="hibrido" {{ request('combustible') == 'hibrido' ? 'selected' : '' }}>Híbrido</option>
                        <option value="electrico" {{ request('combustible') == 'electrico' ? 'selected' : '' }}>Eléctrico</option>
                    </select>
                </div>

                <!-- Rango de Precio (PrecioPublicado) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio Máximo ($)</label>
                    <input type="number" name="precio_max" value="{{ request('precio_max') }}" placeholder="Ej. 350000"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="submit" class="w-full bg-slate-900 text-white py-2 px-4 rounded-md text-sm font-semibold hover:bg-slate-800">
                        Aplicar Filtros
                    </button>
                    <a href="{{ route('catalogo.index') }}" class="bg-gray-200 text-gray-700 py-2 px-3 rounded-md text-sm hover:bg-gray-300">
                        Limpiar
                    </a>
                </div>
            </form>
        </aside>

        <!-- Grid de Resultados -->
        <section class="w-full md:w-3/4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Vehículos Disponibles ({{ $publicaciones->total() }})</h1>
            </div>

            @if($publicaciones->isEmpty())
                <div class="bg-white p-12 text-center rounded-lg border border-gray-200">
                    <p class="text-gray-500 text-lg">No se encontraron vehículos con los filtros seleccionados.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($publicaciones as $pub)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition">
                            <!-- Imagen Principal (Tabla: imagenes -> URL) -->
                            <div class="relative h-48 bg-gray-200">
                                @php
                                    $foto = $pub->vehiculo->imagenes->first();
                                @endphp
                                <img src="{{ $foto ? asset('storage/' . $foto->URL) : 'https://via.placeholder.com/400x250?text=Sin+Foto' }}"
                                     alt="{{ $pub->Titulo }}" class="w-full h-full object-cover">

                                <!-- Badge Certificado -->
                                <span class="absolute top-2 left-2 bg-emerald-600 text-white text-xs font-bold px-2.5 py-1 rounded shadow">
                                ✓ Certificado
                            </span>

                                <!-- Botón Favorito (Tabla: favoritos) -->
                                @auth
                                    <form action="{{ route('favoritos.toggle', $pub->VehiculoID) }}" method="POST" class="absolute top-2 right-2">
                                        @csrf
                                        <button type="submit" class="bg-white/90 hover:bg-white p-2 rounded-full shadow text-red-500" title="Guardar en favoritos">
                                            ♥
                                        </button>
                                    </form>
                                @endauth
                            </div>

                            <!-- Información del Vehículo -->
                            <div class="p-4 flex-grow flex flex-col justify-between">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-semibold">
                                        {{ $pub->vehiculo->modelo->marca->Nombre }} • {{ $pub->vehiculo->Anio }}
                                    </p>
                                    <h3 class="text-lg font-bold text-gray-900 mt-1 line-clamp-1">
                                        {{ $pub->Titulo }}
                                    </h3>

                                    <div class="mt-3 flex flex-wrap gap-2 text-xs text-gray-600">
                                        <span class="bg-gray-100 px-2 py-1 rounded">{{ number_format($pub->vehiculo->Kilometraje) }} km</span>
                                        <span class="bg-gray-100 px-2 py-1 rounded capitalize">{{ $pub->vehiculo->Transmision }}</span>
                                        <span class="bg-gray-100 px-2 py-1 rounded capitalize">{{ $pub->vehiculo->Combustible }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-xl font-extrabold text-slate-900">
                                    ${{ number_format($pub->PrecioPublicado, 2) }}
                                </span>
                                    <a href="{{ route('catalogo.show', $pub->PublicacionID) }}"
                                       class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-3 py-1.5 rounded text-sm">
                                        Ver auto
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="mt-8">
                    {{ $publicaciones->withQueryString()->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
