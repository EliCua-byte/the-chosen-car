@extends('layouts.app')

@section('title', 'Ficha de vehículo - The Chosen Car')

@section('content')
    <section class="mx-auto max-w-3xl space-y-5">
        <a href="{{ route('vehiculos.index') }}" class="text-sm text-slate-700 underline">Volver a mis vehículos</a>

        @if(session('estado'))
            <p role="status" class="rounded-md bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('estado') }}</p>
        @endif

        @error('vehiculo')
            <p role="alert" class="rounded-md bg-red-50 p-3 text-sm text-red-800">{{ $message }}</p>
        @enderror

        <article class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900">{{ $vehiculo->modelo->marca->Nombre }} {{ $vehiculo->modelo->Nombre }} {{ $vehiculo->Anio }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $vehiculo->Estado)) }}</p>

            <dl class="mt-5 grid grid-cols-2 gap-4 text-sm sm:grid-cols-3">
                <div><dt class="font-semibold">Precio base</dt><dd>${{ number_format($vehiculo->Precio, 2) }}</dd></div>
                <div><dt class="font-semibold">Kilometraje</dt><dd>{{ number_format($vehiculo->Kilometraje) }} km</dd></div>
                <div><dt class="font-semibold">VIN</dt><dd>{{ $vehiculo->VIN ?? 'Sin VIN' }}</dd></div>
                <div><dt class="font-semibold">Color</dt><dd>{{ $vehiculo->Color ?? 'Sin especificar' }}</dd></div>
                <div><dt class="font-semibold">Transmisión</dt><dd>{{ $vehiculo->Transmision ?? 'Sin especificar' }}</dd></div>
                <div><dt class="font-semibold">Combustible</dt><dd>{{ $vehiculo->Combustible ?? 'Sin especificar' }}</dd></div>
            </dl>

            @if($vehiculo->Descripcion)
                <p class="mt-5 whitespace-pre-line text-sm text-gray-800">{{ $vehiculo->Descripcion }}</p>
            @endif

            @php($fotos = $vehiculo->imagenes->where('Tipo', 'vehiculo'))
            @if($fotos->isNotEmpty())
                <ul class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach($fotos as $foto)
                        <li>
                            <img src="{{ asset('storage/' . $foto->URL) }}" alt="Foto del vehículo" loading="lazy"
                                 class="aspect-video w-full rounded-md object-cover">
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($vehiculo->esEditable())
                <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-200 pt-4">
                    <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                        Editar vehículo
                    </a>
                    <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar este vehículo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-800">
                            Eliminar vehículo
                        </button>
                    </form>
                </div>
            @endif
        </article>
    </section>
@endsection
