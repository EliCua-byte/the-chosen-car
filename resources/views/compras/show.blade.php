@extends('layouts.app')

@section('title', 'Orden de Compra #' . $compra->CompraID)

@section('content')
    <div class="mb-4 flex justify-between items-center">
        <a href="{{ route('compras.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
            ← Volver a mis compras
        </a>

        <!-- Badge de Estado de la Compra (CK_Compras_Estado: pendiente, confirmada, cancelada, completada) -->
        @php
            $coloresCompra = [
                'pendiente' => 'bg-amber-100 text-amber-800',
                'confirmada' => 'bg-blue-100 text-blue-800',
                'completada' => 'bg-emerald-100 text-emerald-800',
                'cancelada' => 'bg-red-100 text-red-800',
            ];
        @endphp
        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $coloresCompra[$compra->Estado] ?? 'bg-gray-100' }}">
        Estado: {{ $compra->Estado }}
    </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Columna Izquierda (2/3): Detalle de la Orden e Historial de Pagos -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Resumen del Auto Adquirido -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex gap-4 items-center">
                @php
                    $foto = $compra->publicacion->vehiculo->imagenes->where('Tipo', 'vehiculo')->first();
                @endphp
                <img src="{{ $foto ? asset('storage/' . $foto->URL) : 'https://via.placeholder.com/150' }}"
                     class="w-28 h-20 object-cover rounded border">
                <div>
                    <span class="text-xs text-gray-500">Orden #{{ $compra->CompraID }} • {{ \Carbon\Carbon::parse($compra->FechaCompra)->format('d/m/Y H:i') }}</span>
                    <h1 class="text-xl font-bold text-gray-900">{{ $compra->publicacion->Titulo }}</h1>
                    <p class="text-sm text-gray-600">
                        {{ $compra->publicacion->vehiculo->modelo->marca->Nombre }} {{ $compra->publicacion->vehiculo->modelo->Nombre }} ({{ $compra->publicacion->vehiculo->Anio }})
                    </p>
                </div>
            </div>

            <!-- Tabla de Historial de Pagos (Tabla: pagos) -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-5 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Historial de Pagos Registrados</h2>
                </div>

                @if($compra->pagos->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        Aún no has registrado ningún pago para esta compra.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                            <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs">
                                <th class="py-3 px-4">ID</th>
                                <th class="py-3 px-4">Fecha</th>
                                <th class="py-3 px-4">Método</th>
                                <th class="py-3 px-4">Referencia</th>
                                <th class="py-3 px-4">Monto</th>
                                <th class="py-3 px-4">Estado</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            @foreach($compra->pagos as $pago)
                                @php
                                    // CK_Pagos_Estado: pendiente, aprobado, rechazado, reembolsado
                                    $coloresPago = [
                                        'pendiente' => 'bg-amber-100 text-amber-800',
                                        'aprobado' => 'bg-emerald-100 text-emerald-800',
                                        'rechazado' => 'bg-red-100 text-red-800',
                                        'reembolsado' => 'bg-gray-200 text-gray-800',
                                    ];
                                @endphp
                                <tr>
                                    <td class="py-3 px-4 font-mono text-xs">#{{ $pago->PagoID }}</td>
                                    <td class="py-3 px-4">{{ \Carbon\Carbon::parse($pago->FechaPago)->format('d/m/Y') }}</td>
                                    <td class="py-3 px-4 capitalize">{{ $pago->Metodo }}</td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ $pago->Referencia ?? 'N/A' }}</td>
                                    <td class="py-3 px-4 font-semibold">${{ number_format($pago->Monto, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize {{ $coloresPago[$pago->Estado] ?? '' }}">
                                            {{ $pago->Estado }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Columna Derecha (1/3): Balance y Formulario de Nuevo Pago -->
        <div class="space-y-6">
            @php
                $totalPagado = $compra->pagos->where('Estado', 'aprobado')->sum('Monto');
                $saldoPendiente = max(0, $compra->PrecioFinal - $totalPagado);
            @endphp

                <!-- Resumen Financiero -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 space-y-3 text-sm">
                <h3 class="font-bold text-gray-900 text-base border-b pb-2">Balance de Compra</h3>
                <div class="flex justify-between">
                    <span class="text-gray-500">Precio Final Acordado:</span>
                    <span class="font-bold">${{ number_format($compra->PrecioFinal, 2) }}</span>
                </div>
                <div class="flex justify-between text-emerald-700">
                    <span>Pagos Aprobados:</span>
                    <span class="font-bold">- ${{ number_format($totalPagado, 2) }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold border-t pt-2 text-slate-900">
                    <span>Saldo Pendiente:</span>
                    <span>${{ number_format($saldoPendiente, 2) }}</span>
                </div>
            </div>

            <!-- Formulario para Registrar Pago (Tabla: pagos) -->
            @if($saldoPendiente > 0 && !in_array($compra->Estado, ['cancelada', 'completada']))
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-bold text-gray-900 text-base mb-4">Reportar un Pago</h3>

                    <form action="{{ route('pagos.store', $compra->CompraID) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Monto a Reportar ($)</label>
                            <input type="number" step="0.01" max="{{ $saldoPendiente }}" name="Monto"
                                   value="{{ old('Monto', $saldoPendiente) }}" required
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                            @error('Monto') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Método de Pago</label>
                            <select name="Metodo" required class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                                <option value="transferencia">Transferencia Bancaria</option>
                                <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                                <option value="efectivo">Efectivo en Sucursal</option>
                            </select>
                            @error('Metodo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Folio / Referencia Bancaria</label>
                            <input type="text" name="Referencia" value="{{ old('Referencia') }}" placeholder="Ej. SPEI-98237412" required
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                            @error('Referencia') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-4 rounded-lg text-sm">
                            Registrar Comprobante
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
