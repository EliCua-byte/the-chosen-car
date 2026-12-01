@extends('layouts.app')

@section('title', 'Registrar Vehículo - The Chosen Car')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('vehiculos.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                ← Volver a mis vehículos
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Registrar Nuevo Vehículo</h1>
            <p class="text-sm text-gray-600 mb-6">
                Completa los datos técnicos de tu auto. Una vez registrado, pasará a revisión por un mecánico certificado antes de poder publicarse.
            </p>

            <!-- Formulario con enctype para subida de fotos (Tablas: vehiculos, imagenes) -->
            <form action="{{ route('vehiculos.store') }}" method="POST" enctype="multipart/form-data"
                  x-data="{
                  marcas: {{ $marcas->toJson() }},
                  marcaSeleccionada: '{{ old('marca_id') }}',
                  modeloSeleccionado: '{{ old('ModeloID') }}',
                  get modelosDisponibles() {
                      if (!this.marcaSeleccionada) return [];
                      const marca = this.marcas.find(m => m.MarcaID == this.marcaSeleccionada);
                      return marca ? marca.modelos : [];
                  }
              }"
                  class="space-y-6">
                @csrf

                <!-- Selección de Marca y Modelo (Tabla: marcas -> modelos -> ModeloID) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Marca *</label>
                        <select name="marca_id" x-model="marcaSeleccionada" required
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                            <option value="">Selecciona una marca</option>
                            <template x-for="marca in marcas" :key="marca.MarcaID">
                                <option :value="marca.MarcaID" x-text="marca.Nombre" :selected="marca.MarcaID == marcaSeleccionada"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Modelo *</label>
                        <select name="ModeloID" x-model="modeloSeleccionado" :disabled="!marcaSeleccionada" required
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border disabled:bg-gray-100">
                            <option value="">Selecciona un modelo</option>
                            <template x-for="modelo in modelosDisponibles" :key="modelo.ModeloID">
                                <option :value="modelo.ModeloID" x-text="modelo.Nombre" :selected="modelo.ModeloID == modeloSeleccionado"></option>
                            </template>
                        </select>
                        @error('ModeloID') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Año, VIN y Kilometraje (CK_Vehiculos_Anio, VIN unique, CK_Vehiculos_Kilometraje) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" name="Anio" min="1886" max="{{ date('Y') + 1 }}" value="{{ old('Anio') }}" required placeholder="Ej. 2021"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Anio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kilometraje (km) *</label>
                        <input type="number" name="Kilometraje" min="0" value="{{ old('Kilometraje') }}" required placeholder="Ej. 45000"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Kilometraje') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Número de Serie (VIN)</label>
                        <input type="text" name="VIN" maxlength="17" value="{{ old('VIN') }}" placeholder="17 caracteres"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border uppercase font-mono">
                        @error('VIN') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Color, Transmisión y Combustible -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                        <input type="text" name="Color" maxlength="40" value="{{ old('Color') }}" placeholder="Ej. Blanco Perlado"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Color') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transmisión</label>
                        <select name="Transmision" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                            <option value="">Seleccionar...</option>
                            <option value="automatica" {{ old('Transmision') == 'automatica' ? 'selected' : '' }}>Automática</option>
                            <option value="manual" {{ old('Transmision') == 'manual' ? 'selected' : '' }}>Manual</option>
                        </select>
                        @error('Transmision') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Combustible</label>
                        <select name="Combustible" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                            <option value="">Seleccionar...</option>
                            <option value="gasolina" {{ old('Combustible') == 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                            <option value="diesel" {{ old('Combustible') == 'diesel' ? 'selected' : '' }}>Diésel</option>
                            <option value="hibrido" {{ old('Combustible') == 'hibrido' ? 'selected' : '' }}>Híbrido</option>
                            <option value="electrico" {{ old('Combustible') == 'electrico' ? 'selected' : '' }}>Eléctrico</option>
                        </select>
                        @error('Combustible') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Precio Estimado (Tabla: vehiculos -> Precio) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio Base Esperado ($) *</label>
                    <input type="number" step="0.01" min="0" name="Precio" value="{{ old('Precio') }}" required placeholder="Ej. 285000.00"
                           class="w-full sm:w-1/2 border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                    @error('Precio') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción General y Equipamiento</label>
                    <textarea name="Descripcion" rows="4" placeholder="Detalla estado estético, servicios de agencia, único dueño, equipamiento extra..."
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">{{ old('Descripcion') }}</textarea>
                    @error('Descripcion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Subida de Fotos del Vehículo (Tabla: imagenes -> Tipo = 'vehiculo') -->
                <div class="border-t pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fotografías del Vehículo *</label>
                    <p class="text-xs text-gray-500 mb-2">Puedes seleccionar varias imágenes (JPG, PNG, WEBP). Se guardarán con Tipo = 'vehiculo'.</p>
                    <input type="file" name="imagenes[]" multiple accept="image/*" required
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    @error('imagenes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    @error('imagenes.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('vehiculos.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-sm shadow">
                        Guardar y Solicitar Inspección
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
