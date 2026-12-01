@extends('layouts.app')

@section('title', 'Panel de Administración - The Chosen Car')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Administración del Sistema</h1>
        <p class="text-sm text-gray-600">Gestiona catálogos vehiculares, mecánicos certificados y conciliación de pagos.</p>
    </div>

    <!-- Navegación por Pestañas con Alpine.js -->
    <div x-data="{ tab: 'pagos' }" class="space-y-6">
        <div class="border-b border-gray-200 flex space-x-6">
            <button @click="tab = 'pagos'"
                    :class="tab === 'pagos' ? 'border-amber-500 text-slate-900 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="py-3 px-1 border-b-2 text-sm">
                Conciliación de Pagos ({{ $pagosPendientes->count() }})
            </button>
            <button @click="tab = 'vehiculos'"
                    :class="tab === 'vehiculos' ? 'border-amber-500 text-slate-900 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="py-3 px-1 border-b-2 text-sm">
                Marcas y Modelos
            </button>
            <button @click="tab = 'mecanicos'"
                    :class="tab === 'mecanicos' ? 'border-amber-500 text-slate-900 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="py-3 px-1 border-b-2 text-sm">
                Mecánicos Certificados
            </button>
        </div>

        <!-- TAB 1: Conciliación de Pagos Pendientes (Tabla: pagos) -->
        <div x-show="tab === 'pagos'" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b">
                <h2 class="text-lg font-bold text-gray-900">Pagos Reportados Pendientes de Validación</h2>
            </div>

            @if($pagosPendientes->isEmpty())
                <div class="p-8 text-center text-gray-500 text-sm">No hay pagos pendientes por validar.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                        <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs">
                            <th class="py-3 px-4">Pago ID</th>
                            <th class="py-3 px-4">Comprador</th>
                            <th class="py-3 px-4">Vehículo / Compra</th>
                            <th class="py-3 px-4">Método / Referencia</th>
                            <th class="py-3 px-4">Monto</th>
                            <th class="py-3 px-4 text-right">Validación</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                        @foreach($pagosPendientes as $pago)
                            <tr>
                                <td class="py-3 px-4 font-mono text-xs">#{{ $pago->PagoID }}</td>
                                <td class="py-3 px-4">
                                    <span class="font-semibold block">{{ $pago->compra->comprador->Nombre }} {{ $pago->compra->comprador->Apellidos }}</span>
                                    <span class="text-xs text-gray-500">{{ $pago->compra->comprador->Correo }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-medium block">{{ $pago->compra->publicacion->Titulo }}</span>
                                    <span class="text-xs text-gray-500">Orden #{{ $pago->CompraID }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="capitalize font-semibold block">{{ $pago->Metodo }}</span>
                                    <span class="font-mono text-xs text-gray-600">{{ $pago->Referencia }}</span>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900">${{ number_format($pago->Monto, 2) }}</td>
                                <td class="py-3 px-4 text-right space-x-2">
                                    <form action="{{ route('admin.pagos.aprobar', $pago->PagoID) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded">
                                            ✓ Aprobar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- TAB 2: Catálogo de Marcas y Modelos (Tablas: marcas, modelos) -->
        <div x-show="tab === 'vehiculos'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Agregar Marca -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 h-fit">
                <h3 class="text-base font-bold text-gray-900 mb-4">Registrar Nueva Marca</h3>
                <form action="{{ route('admin.marcas.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="Nombre" maxlength="80" required placeholder="Ej. Toyota, Mazda, Ford..."
                           class="flex-grow border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                    <button type="submit" class="bg-slate-900 text-white font-semibold px-4 py-2 rounded-md text-sm">
                        Guardar
                    </button>
                </form>

                <h3 class="text-base font-bold text-gray-900 mt-8 mb-4 border-t pt-6">Registrar Nuevo Modelo</h3>
                <form action="{{ route('admin.modelos.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Marca</label>
                        <select name="MarcaID" required class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                            <option value="">Selecciona una marca...</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->MarcaID }}">{{ $marca->Nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nombre del Modelo</label>
                        <input type="text" name="Nombre" maxlength="100" required placeholder="Ej. Corolla, CX-5, Mustang..."
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                    </div>
                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold py-2 rounded-md text-sm">
                        Agregar Modelo
                    </button>
                </form>
            </div>

            <!-- Listado de Marcas y sus Modelos -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4">Catálogo Actual</h3>
                <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                    @foreach($marcas as $marca)
                        <div class="border rounded p-3">
                            <h4 class="font-bold text-slate-900 text-sm">{{ $marca->Nombre }}</h4>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @forelse($marca->modelos as $modelo)
                                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded">
                                    {{ $modelo->Nombre }}
                                </span>
                                @empty
                                    <span class="text-xs text-gray-400 italic">Sin modelos registrados</span>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 3: Gestión de Mecánicos Certificados (Tabla: mecanicos) -->
        <div x-show="tab === 'mecanicos'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Alta de Mecánico -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 h-fit">
                <h3 class="text-base font-bold text-gray-900 mb-4">Registrar Mecánico Certificado</h3>
                <form action="{{ route('admin.mecanicos.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Usuario *</label>
                        <select name="UsuarioID" required class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                            <option value="">Selecciona usuario...</option>
                            @foreach($usuariosDisponibles as $usr)
                                <option value="{{ $usr->UsuarioID }}">{{ $usr->Nombre }} {{ $usr->Apellidos }} ({{ $usr->Correo }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Número de Certificación *</label>
                        <input type="text" name="NumeroCertificacion" maxlength="100" required placeholder="Ej. ASE-994821"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Institución Certificadora</label>
                        <input type="text" name="InstitucionCertificadora" maxlength="150" placeholder="Ej. CEDVA / ASE"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Vencimiento de Certificación</label>
                        <input type="date" name="FechaVencimiento"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm p-2 border">
                    </div>

                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-2.5 rounded-md text-sm">
                        Habilitar Mecánico
                    </button>
                </form>
            </div>

            <!-- Lista de Mecánicos Activos -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-5 border-b">
                    <h3 class="text-base font-bold text-gray-900">Padrón de Mecánicos</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                        <tr class="bg-gray-50 border-b text-gray-600 uppercase text-xs">
                            <th class="py-3 px-4">Mecánico</th>
                            <th class="py-3 px-4">Certificación</th>
                            <th class="py-3 px-4">Vencimiento</th>
                            <th class="py-3 px-4">Estado</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                        @foreach($mecanicos as $mec)
                            <tr>
                                <td class="py-3 px-4 font-semibold">
                                    {{ $mec->usuario->Nombre }} {{ $mec->usuario->Apellidos }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-mono text-xs block">{{ $mec->NumeroCertificacion }}</span>
                                    <span class="text-xs text-gray-500">{{ $mec->InstitucionCertificadora ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs">{{ $mec->FechaVencimiento ?? 'Sin vencimiento' }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize {{ $mec->Estado === 'activo' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $mec->Estado }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
