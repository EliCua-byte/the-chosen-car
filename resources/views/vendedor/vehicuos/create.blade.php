@extends('layouts.app')

@section('title', $vehiculo->exists ? 'Editar vehículo - The Chosen Car' : 'Registrar vehículo - The Chosen Car')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('vehiculos.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                ← Volver a mis vehículos
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $vehiculo->exists ? 'Editar vehículo' : 'Registrar vehículo' }}</h1>
            <p class="text-sm text-gray-600 mb-6">
                {{ $vehiculo->exists ? 'Actualiza los datos de tu vehículo.' : 'Completa los datos de tu vehículo y agrega sus fotografías.' }}
            </p>

            <form action="{{ $vehiculo->exists ? route('vehiculos.update', $vehiculo) : route('vehiculos.store') }}"
                  method="POST" enctype="multipart/form-data"
                  class="space-y-6">
                @csrf
                @if($vehiculo->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="ModeloID" class="block text-sm font-medium text-gray-700 mb-1">Marca y modelo *</label>
                    <select id="ModeloID" name="ModeloID" required
                            class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        <option value="">Selecciona un modelo</option>
                        @foreach($marcas as $marca)
                            <optgroup label="{{ $marca->Nombre }}">
                                @foreach($marca->modelo as $modelo)
                                    <option value="{{ $modelo->ModeloID }}" @selected(old('ModeloID', $vehiculo->ModeloID) == $modelo->ModeloID)>
                                        {{ $modelo->Nombre }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('ModeloID') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Año, VIN y Kilometraje (CK_Vehiculos_Anio, VIN unique, CK_Vehiculos_Kilometraje) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" name="Anio" min="1886" max="{{ now()->year + 1 }}" value="{{ old('Anio', $vehiculo->Anio) }}" required placeholder="Ej. 2021"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Anio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kilometraje (km) *</label>
                        <input type="number" name="Kilometraje" min="0" value="{{ old('Kilometraje', $vehiculo->Kilometraje) }}" required placeholder="Ej. 45000"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Kilometraje') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Número de Serie (VIN)</label>
                        <input type="text" name="VIN" minlength="11" maxlength="17" value="{{ old('VIN', $vehiculo->VIN) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border uppercase font-mono">
                        @error('VIN') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Color, Transmisión y Combustible -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                        <input type="text" name="Color" maxlength="40" value="{{ old('Color', $vehiculo->Color) }}" placeholder="Ej. Blanco Perlado"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                        @error('Color') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transmisión</label>
                        <select name="Transmision" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                            <option value="">Seleccionar...</option>
                            <option value="automatica" @selected(old('Transmision', $vehiculo->Transmision) === 'automatica')>Automática</option>
                            <option value="manual" @selected(old('Transmision', $vehiculo->Transmision) === 'manual')>Manual</option>
                        </select>
                        @error('Transmision') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Combustible</label>
                        <select name="Combustible" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                            <option value="">Seleccionar...</option>
                            <option value="gasolina" @selected(old('Combustible', $vehiculo->Combustible) === 'gasolina')>Gasolina</option>
                            <option value="diesel" @selected(old('Combustible', $vehiculo->Combustible) === 'diesel')>Diésel</option>
                            <option value="hibrido" @selected(old('Combustible', $vehiculo->Combustible) === 'hibrido')>Híbrido</option>
                            <option value="electrico" @selected(old('Combustible', $vehiculo->Combustible) === 'electrico')>Eléctrico</option>
                        </select>
                        @error('Combustible') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Precio Estimado (Tabla: vehiculos -> Precio) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio Base Esperado ($) *</label>
                    <input type="number" step="0.01" min="0" name="Precio" value="{{ old('Precio', $vehiculo->Precio) }}" required placeholder="Ej. 285000.00"
                           class="w-full sm:w-1/2 border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">
                    @error('Precio') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción General y Equipamiento</label>
                    <textarea name="Descripcion" rows="4" maxlength="3000" placeholder="Detalla estado estético, servicios de agencia, único dueño, equipamiento extra..."
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2.5 border">{{ old('Descripcion', $vehiculo->Descripcion) }}</textarea>
                    @error('Descripcion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Subida de Fotos del Vehículo (Tabla: imagenes -> Tipo = 'vehiculo') -->
                <div class="border-t pt-4">
                    <label for="imagenes" class="block text-sm font-medium text-gray-700 mb-1">{{ $vehiculo->exists ? 'Agregar fotografías' : 'Fotografías del vehículo *' }}</label>
                    <p class="text-xs text-gray-500 mb-2">Puedes subir hasta 3 imágenes JPG, PNG o WebP de 2 MB cada una.</p>
                    <input id="imagenes" type="file" name="imagenes[]" multiple accept="image/jpeg,image/png,image/webp" @if(! $vehiculo->exists) required @endif
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    @error('imagenes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    @foreach($errors->get('imagenes.*') as $erroresDeImagen)
                        @foreach($erroresDeImagen as $errorDeImagen)
                            <p class="text-red-500 text-xs">{{ $errorDeImagen }}</p>
                        @endforeach
                    @endforeach
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('vehiculos.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-sm shadow">
                        {{ $vehiculo->exists ? 'Guardar cambios' : 'Registrar vehículo' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
