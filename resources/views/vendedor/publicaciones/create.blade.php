@extends('layouts.app')

@section('title', 'Publicar Anuncio - The Chosen Car')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('vehiculos.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                ← Volver a mis vehículos
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Banner de Certificación Aprobada -->
            @php
                $certificado = $vehiculo->inspecciones->where('Resultado', 'aprobado')->last()?->certificado;
            @endphp
            <div class="bg-emerald-600 text-white p-4 flex justify-between items-center">
                <div>
                    <p class="text-xs uppercase font-bold tracking-wider opacity-90">Vehículo Certificado</p>
                    <h2 class="text-lg font-bold">
                        {{ $vehiculo->modelo->marca->Nombre }} {{ $vehiculo->modelo->Nombre }} ({{ $vehiculo->Anio }})
                    </h2>
                </div>
                @if($certificado)
                    <span class="bg-emerald-800 px-3 py-1 rounded text-xs font-mono">
                    Cert: {{ $certificado->Codigo }}
                </span>
                @endif
            </div>

            <!-- Formulario de Publicación (Tabla: publicaciones) -->
            <form action="{{ route('publicaciones.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                <input type="hidden" name="VehiculoID" value="{{ $vehiculo->VehiculoID }}">

                <!-- Título Comercial (Tabla: publicaciones -> Titulo) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Título de la Publicación *</label>
                    <input type="text" name="Titulo" maxlength="150" required
                           value="{{ old('Titulo', $vehiculo->modelo->marca->Nombre . ' ' . $vehiculo->modelo->Nombre . ' ' . $vehiculo->Anio . ' Certificado') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                    <p class="text-xs text-gray-500 mt-1">Un buen título ayuda a destacar tu auto en el catálogo.</p>
                    @error('Titulo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Precio Publicado (Tabla: publicaciones -> PrecioPublicado) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Venta al Público ($) *</label>
                    <input type="number" step="0.01" min="0" name="PrecioPublicado" required
                           value="{{ old('PrecioPublicado', $vehiculo->Precio) }}"
                           class="w-full sm:w-1/2 border-gray-300 rounded-md shadow-sm text-sm p-2.5 border font-bold text-lg">
                    <p class="text-xs text-gray-500 mt-1">Precio base registrado inicialmente: ${{ number_format($vehiculo->Precio, 2) }}</p>
                    @error('PrecioPublicado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Descripción de Venta (Tabla: publicaciones -> Descripcion) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción Comercial del Anuncio</label>
                    <textarea name="Descripcion" rows="5"
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">{{ old('Descripcion', $vehiculo->Descripcion) }}</textarea>
                    @error('Descripcion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Estado Inicial de la Publicación (CK_Publicaciones_Estado: borrador, activa, pausada) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visibilidad al Guardar *</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Estado" value="activa" checked class="text-amber-500">
                            <span class="text-sm font-medium text-gray-800">Publicar inmediatamente (Activa)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Estado" value="borrador" class="text-amber-500">
                            <span class="text-sm font-medium text-gray-600">Guardar como Borrador</span>
                        </label>
                    </div>
                    @error('Estado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('vehiculos.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold rounded-lg text-sm shadow">
                        Publicar Vehículo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
