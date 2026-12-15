@extends('layouts.app')

@section('title', 'Mis Vehículos - Panel de Vendedor')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mis Vehículos Registrados</h1>
            <p class="text-sm text-gray-600">Gestiona tus autos, revisa su estado de inspección y publícalos cuando sean aprobados.</p>
        </div>
        <a href="{{ route('vehiculos.create') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold px-4 py-2.5 rounded-lg text-sm shadow">
            + Registrar Nuevo Vehículo
        </a>
    </div>

    @if(session('estado'))
        <p role="status" class="mb-4 rounded-md bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('estado') }}</p>
    @endif

    @if($vehiculos->isEmpty())
        <div class="bg-white p-12 text-center rounded-lg border border-gray-200">
            <p class="text-gray-500 mb-4">Aún no has registrado ningún vehículo para vender.</p>
            <a href="{{ route('vehiculos.create') }}" class="inline-block bg-slate-900 text-white px-5 py-2 rounded-md text-sm font-semibold">
                Registrar mi primer auto
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                    <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs">
                        <th class="py-3 px-4">Vehículo</th>
                        <th class="py-3 px-4">VIN / Año</th>
                        <th class="py-3 px-4">Precio Base</th>
                        <th class="py-3 px-4">Estado del Flujo</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach($vehiculos as $vehiculo)
                        @php
                            $foto = $vehiculo->imagenes->where('Tipo', 'vehiculo')->first();

                            // CK_Vehiculos_Estado: registrado, en_inspeccion, en_reparacion, aprobado, publicado, vendido, rechazado
                            $badges = [
                                'registrado'    => ['bg-gray-100 text-gray-800', 'Registrado (Pendiente inspección)'],
                                'en_inspeccion' => ['bg-blue-100 text-blue-800', 'En Inspección'],
                                'en_reparacion' => ['bg-orange-100 text-orange-800', 'En Reparación'],
                                'aprobado'      => ['bg-emerald-100 text-emerald-800', 'Aprobado (Listo para publicar)'],
                                'publicado'     => ['bg-indigo-100 text-indigo-800', 'Publicado en Catálogo'],
                                'vendido'       => ['bg-slate-800 text-white', 'Vendido'],
                                'rechazado'     => ['bg-red-100 text-red-800', 'Rechazado en Inspección'],
                            ];
                            $estadoInfo = $badges[$vehiculo->Estado] ?? ['bg-gray-100 text-gray-800', $vehiculo->Estado];
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <!-- Vehículo + Miniatura -->
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($foto)
                                        <img src="{{ asset('storage/' . $foto->URL) }}" alt=""
                                             class="w-16 h-12 object-cover rounded border">
                                    @endif
                                    <div>
                                        <p class="font-bold text-gray-900">
                                            {{ $vehiculo->modelo->marca->Nombre }} {{ $vehiculo->modelo->Nombre }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ number_format($vehiculo->Kilometraje) }} km • {{ ucfirst($vehiculo->Color ?? 'S/C') }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- VIN y Año -->
                            <td class="py-4 px-4">
                                <span class="font-semibold block">{{ $vehiculo->Anio }}</span>
                                <span class="font-mono text-xs text-gray-500">{{ $vehiculo->VIN ?? 'Sin VIN' }}</span>
                            </td>

                            <!-- Precio -->
                            <td class="py-4 px-4 font-semibold text-gray-900">
                                ${{ number_format($vehiculo->Precio, 2) }}
                            </td>

                            <!-- Estado del Ciclo de Vida -->
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $estadoInfo[0] }}">
                                    {{ $estadoInfo[1] }}
                                </span>
                            </td>

                            <!-- Acciones Contextuales según Estado -->
                            <td class="py-4 px-4 text-right space-x-2">
                                <a href="{{ route('vehiculos.show', $vehiculo) }}"
                                   class="inline-block border border-gray-300 hover:bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1.5 rounded">
                                    Ver ficha
                                </a>

                                @if($vehiculo->Estado === 'aprobado')
                                    <a href="{{ route('publicaciones.create', $vehiculo->VehiculoID) }}"
                                       class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded shadow">
                                        Publicar Anuncio
                                    </a>
                                @endif

                                @php
                                    $publicacion = $vehiculo->publicaciones->whereIn('Estado', ['activa', 'vendida'])->sortByDesc('PublicacionID')->first();
                                @endphp
                                @if($vehiculo->Estado === 'publicado' && $publicacion)
                                    <a href="{{ route('catalogo.show', $publicacion) }}"
                                       class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                        Ver Anuncio
                                    </a>
                                @endif

                                @if($vehiculo->esEditable())
                                    <a href="{{ route('vehiculos.edit', $vehiculo->VehiculoID) }}"
                                       class="inline-block border border-gray-300 hover:bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1.5 rounded">
                                        Editar
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-4">
        {{ $vehiculos->links() }}
    </div>
@endsection
