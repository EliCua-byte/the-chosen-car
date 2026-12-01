@extends('layouts.app')

@section('title', 'Confirmar Compra - The Chosen Car')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Resumen y Confirmación de Compra</h1>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Resumen del Vehículo -->
            <div class="p-6 bg-slate-50 border-b border-gray-200 flex flex-col sm:flex-row gap-4 items-center">
                @php
                    $foto = $publicacion->vehiculo->imagenes->where('Tipo', 'vehiculo')->first();
                @endphp
                <img src="{{ $foto ? asset('storage/' . $foto->URL) : 'https://via.placeholder.com/150' }}"
                     class="w-32 h-24 object-cover rounded border">

                <div class="flex-grow">
                    <span class="text-xs bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-semibold">Certificado</span>
                    <h2 class="text-lg font-bold text-gray-900 mt-1">{{ $publicacion->Titulo }}</h2>
                    <p class="text-sm text-gray-600">
                        {{ $publicacion->vehiculo->modelo->marca->Nombre }} {{ $publicacion->vehiculo->modelo->Nombre }} ({{ $publicacion->vehiculo->Anio }}) •
                        {{ number_format($publicacion->vehiculo->Kilometraje) }} km
                    </p>
                    <p class="text-xs text-gray-500 font-mono mt-1">VIN: {{ $publicacion->vehiculo->VIN }}</p>
                </div>
            </div>

            <!-- Formulario que inserta en `compras` (y opcionalmente el primer registro en `pagos`) -->
            <form action="{{ route('compras.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <input type="hidden" name="PublicacionID" value="{{ $publicacion->PublicacionID }}">
                <input type="hidden" name="PrecioFinal" value="{{ $publicacion->PrecioPublicado }}">

                <!-- Datos del Comprador (Solo lectura desde Auth) -->
                <div>
                    <h3 class="text-md font-semibold text-gray-800 mb-3">Datos del Comprador</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-4 rounded text-sm">
                        <div>
                            <span class="text-gray-500 block">Nombre Completo</span>
                            <span class="font-medium">{{ auth()->user()->Nombre }} {{ auth()->user()->Apellidos }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Correo Electrónico</span>
                            <span class="font-medium">{{ auth()->user()->Correo }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Teléfono de Contacto</span>
                            <span class="font-medium">{{ auth()->user()->Telefono ?? 'No registrado' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Selección de Método de Pago Inicial (Tabla: pagos -> CK_Pagos_Metodo) -->
                <div>
                    <h3 class="text-md font-semibold text-gray-800 mb-3">Método de Pago Preferido</h3>
                    <p class="text-xs text-gray-500 mb-3">
                        Al confirmar, se generará tu orden de compra en estado <strong>pendiente</strong> y podrás subir tus comprobantes de pago.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-amber-50">
                            <input type="radio" name="Metodo" value="transferencia" required checked class="text-amber-500">
                            <span class="text-sm font-medium">Transferencia</span>
                        </label>
                        <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-amber-50">
                            <input type="radio" name="Metodo" value="tarjeta" required class="text-amber-500">
                            <span class="text-sm font-medium">Tarjeta</span>
                        </label>
                        <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-amber-50">
                            <input type="radio" name="Metodo" value="efectivo" required class="text-amber-500">
                            <span class="text-sm font-medium">Efectivo</span>
                        </label>
                    </div>
                    @error('Metodo')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Desglose Total -->
                <div class="border-t pt-4 flex justify-between items-center">
                    <span class="text-gray-600 font-medium">Total a Pagar:</span>
                    <span class="text-2xl font-extrabold text-slate-900">
                    ${{ number_format($publicacion->PrecioPublicado, 2) }}
                </span>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('catalogo.show', $publicacion->PublicacionID) }}"
                       class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold rounded-lg text-sm shadow">
                        Confirmar Orden de Compra
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
