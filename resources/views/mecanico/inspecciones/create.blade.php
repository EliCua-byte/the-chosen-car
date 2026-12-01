@extends('layouts.app')

@section('title', 'Inspección Técnica - The Chosen Car')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('inspecciones.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                ← Volver a la bandeja de taller
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Cabecera con Datos del Vehículo a Evaluar -->
            <div class="p-6 bg-slate-50 border-b border-gray-200">
                <span class="text-xs font-bold uppercase text-amber-600">Hoja de Evaluación Técnica</span>
                <h1 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $vehiculo->modelo->marca->Nombre }} {{ $vehiculo->modelo->Nombre }} ({{ $vehiculo->Anio }})
                </h1>
                <div class="mt-2 flex flex-wrap gap-4 text-xs text-gray-600 font-mono">
                    <span>VIN: <strong>{{ $vehiculo->VIN ?? 'N/A' }}</strong></span>
                    <span>•</span>
                    <span>Km declarado por vendedor: <strong>{{ number_format($vehiculo->Kilometraje) }} km</strong></span>
                </div>
            </div>

            <!-- Formulario de Dictamen (Tablas: inspecciones, certificados, reparaciones, imagenes) -->
            <form action="{{ route('inspecciones.store') }}" method="POST" enctype="multipart/form-data"
                  x-data="{ resultado: '{{ old('Resultado', 'aprobado') }}' }"
                  class="p-6 sm:p-8 space-y-6">
                @csrf
                <input type="hidden" name="VehiculoID" value="{{ $vehiculo->VehiculoID }}">

                <!-- Kilometraje Verificado en Taller (CK_Inspecciones_Kilometraje >= 0) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kilometraje Verificado en Odómetro (km) *</label>
                    <input type="number" name="KilometrajeInspeccion" min="0" required
                           value="{{ old('KilometrajeInspeccion', $vehiculo->Kilometraje) }}"
                           class="w-full sm:w-1/2 border-gray-300 rounded-md shadow-sm text-sm p-2.5 border font-semibold">
                    @error('KilometrajeInspeccion') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                </div>

                <!-- Dictamen / Resultado (CK_Inspecciones_Resultado: aprobado, requiere_reparacion, rechazado) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dictamen Final de Inspección *</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="border-2 rounded-lg p-3 cursor-pointer transition"
                               :class="resultado === 'aprobado' ? 'border-emerald-500 bg-emerald-50' : 'border-gray-200'">
                            <input type="radio" name="Resultado" value="aprobado" x-model="resultado" class="sr-only">
                            <span class="font-bold text-emerald-800 block text-sm">✓ Aprobado</span>
                            <span class="text-xs text-gray-600">Emite certificado y habilita venta.</span>
                        </label>

                        <label class="border-2 rounded-lg p-3 cursor-pointer transition"
                               :class="resultado === 'requiere_reparacion' ? 'border-orange-500 bg-orange-50' : 'border-gray-200'">
                            <input type="radio" name="Resultado" value="requiere_reparacion" x-model="resultado" class="sr-only">
                            <span class="font-bold text-orange-800 block text-sm">⚠ Requiere Reparación</span>
                            <span class="text-xs text-gray-600">Abre orden de taller antes de aprobar.</span>
                        </label>

                        <label class="border-2 rounded-lg p-3 cursor-pointer transition"
                               :class="resultado === 'rechazado' ? 'border-red-500 bg-red-50' : 'border-gray-200'">
                            <input type="radio" name="Resultado" value="rechazado" x-model="resultado" class="sr-only">
                            <span class="font-bold text-red-800 block text-sm">✕ Rechazado</span>
                            <span class="text-xs text-gray-600">No cumple estándares de seguridad.</span>
                        </label>
                    </div>
                    @error('Resultado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Campos Condicionales si Resultado == 'aprobado' (Tabla: certificados) -->
                <div x-show="resultado === 'aprobado'" x-transition class="bg-emerald-50 border border-emerald-200 p-4 rounded-lg space-y-4">
                    <h3 class="text-sm font-bold text-emerald-900">Datos del Certificado a Emitir</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-emerald-900 mb-1">Código de Certificado *</label>
                            <input type="text" name="Codigo" value="{{ old('Codigo', 'CERT-' . date('Y') . '-' . str_pad($vehiculo->VehiculoID, 5, '0', STR_PAD_LEFT)) }}"
                                   :required="resultado === 'aprobado'"
                                   class="w-full border-emerald-300 rounded-md text-sm p-2 border font-mono bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-emerald-900 mb-1">Fecha de Vencimiento</label>
                            <input type="date" name="FechaVencimiento" value="{{ old('FechaVencimiento', now()->addMonths(6)->format('Y-m-d')) }}"
                                   class="w-full border-emerald-300 rounded-md text-sm p-2 border bg-white">
                        </div>
                    </div>
                </div>

                <!-- Campos Condicionales si Resultado == 'requiere_reparacion' (Tabla: reparaciones) -->
                <div x-show="resultado === 'requiere_reparacion'" x-transition class="bg-orange-50 border border-orange-200 p-4 rounded-lg space-y-4">
                    <h3 class="text-sm font-bold text-orange-900">Orden de Reparación Requerida</h3>
                    <div>
                        <label class="block text-xs font-semibold text-orange-900 mb-1">Descripción de Fallas a Reparar *</label>
                        <textarea name="DescripcionReparacion" rows="3" :required="resultado === 'requiere_reparacion'"
                                  placeholder="Ej. Cambio de balatas delanteras, rectificado de discos y alineación..."
                                  class="w-full border-orange-300 rounded-md text-sm p-2 border bg-white">{{ old('DescripcionReparacion') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-orange-900 mb-1">Costo Estimado ($)</label>
                            <input type="number" step="0.01" min="0" name="Costo" value="{{ old('Costo', '0.00') }}"
                                   class="w-full border-orange-300 rounded-md text-sm p-2 border bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-orange-900 mb-1">Fecha de Inicio</label>
                            <input type="date" name="FechaInicio" value="{{ old('FechaInicio', date('Y-m-d')) }}"
                                   class="w-full border-orange-300 rounded-md text-sm p-2 border bg-white">
                        </div>
                    </div>
                </div>

                <!-- Observaciones Generales (Tabla: inspecciones -> Observaciones) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones Técnicas Generales</label>
                    <textarea name="Observaciones" rows="3" placeholder="Estado de motor, transmisión, suspensión, carrocería y escáner OBD2..."
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">{{ old('Observaciones') }}</textarea>
                </div>

                <!-- Evidencia Fotográfica de Inspección (Tabla: imagenes -> Tipo = 'inspeccion') -->
                <div class="border-t pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Evidencia Fotográfica de Inspección (Opcional)</label>
                    <p class="text-xs text-gray-500 mb-2">Se guardarán en la tabla `imagenes` con `Tipo = 'inspeccion'`.</p>
                    <input type="file" name="evidencias[]" multiple accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('inspecciones.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-sm shadow">
                        Guardar Dictamen de Inspección
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
