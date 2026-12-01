@extends('layouts.app')

@section('title', 'Actualizar Reparación #' . $reparacion->ReparacionID)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('inspecciones.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                ← Volver a la bandeja de taller
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Cabecera de la Orden de Reparación -->
            <div class="p-6 bg-orange-50 border-b border-orange-200 flex justify-between items-start">
                <div>
                    <span class="text-xs font-bold uppercase text-orange-800">Orden de Reparación #{{ $reparacion->ReparacionID }}</span>
                    <h1 class="text-xl font-bold text-gray-900 mt-1">
                        {{ $reparacion->inspeccion->vehiculo->modelo->marca->Nombre }}
                        {{ $reparacion->inspeccion->vehiculo->modelo->Nombre }}
                        ({{ $reparacion->inspeccion->vehiculo->Anio }})
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Derivada de Inspección #{{ $reparacion->InspeccionID }} • VIN: {{ $reparacion->inspeccion->vehiculo->VIN ?? 'N/A' }}
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-orange-200 text-orange-900">
                {{ str_replace('_', ' ', $reparacion->Estado) }}
            </span>
            </div>

            <!-- Formulario de Actualización (Tablas: reparaciones, imagenes) -->
            <form action="{{ route('reparaciones.update', $reparacion->ReparacionID) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- Descripción de Trabajos (Tabla: reparaciones -> Descripcion) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detalle de Trabajos y Refacciones *</label>
                    <textarea name="Descripcion" rows="4" required
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">{{ old('Descripcion', $reparacion->Descripcion) }}</textarea>
                    @error('Descripcion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Costo y Fechas (CK_Reparaciones_Costo >= 0, CK_Reparaciones_Fechas: FechaFin >= FechaInicio) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Costo Total ($) *</label>
                        <input type="number" step="0.01" min="0" name="Costo" required
                               value="{{ old('Costo', $reparacion->Costo) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border font-semibold">
                        @error('Costo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Inicio</label>
                        <input type="date" name="FechaInicio"
                               value="{{ old('FechaInicio', $reparacion->FechaInicio) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('FechaInicio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Finalización</label>
                        <input type="date" name="FechaFin"
                               value="{{ old('FechaFin', $reparacion->FechaFin) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('FechaFin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Estado de la Reparación (CK_Reparaciones_Estado: pendiente, en_proceso, completada) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado de la Orden *</label>
                    <select name="Estado" required class="w-full sm:w-1/2 border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        <option value="pendiente" {{ old('Estado', $reparacion->Estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ old('Estado', $reparacion->Estado) == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="completada" {{ old('Estado', $reparacion->Estado) == 'completada' ? 'selected' : '' }}>Completada (Lista para re-inspección)</option>
                    </select>
                    @error('Estado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Evidencias Fotográficas de Reparación (Tabla: imagenes -> Tipo = 'reparacion') -->
                <div class="border-t pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subir Evidencia de Reparación (Opcional)</label>
                    <p class="text-xs text-gray-500 mb-2">Fotos de piezas reemplazadas o trabajo terminado (`Tipo = 'reparacion'`). </p>
                    <input type="file" name="evidencias_reparacion[]" multiple accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">

                    <!-- Galería de Evidencias Previas de Reparación -->
                    @php
                        $fotosReparacion = $reparacion->inspeccion->vehiculo->imagenes->where('Tipo', 'reparacion');
                    @endphp
                    @if($fotosReparacion->isNotEmpty())
                        <div class="mt-4">
                            <p class="text-xs font-semibold text-gray-600 mb-2">Evidencias cargadas anteriormente:</p>
                            <div class="flex gap-2 overflow-x-auto">
                                @foreach($fotosReparacion as $img)
                                    <img src="{{ asset('storage/' . $img->URL) }}" class="w-20 h-16 object-cover rounded border">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('inspecciones.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-sm shadow">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
