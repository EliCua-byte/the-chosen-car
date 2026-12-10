@extends('layouts.app')

@section('title', $publicacion->Titulo . ' - El carro elegido')

@section('content')
    <style>
        .ece-show {
            --ece-paper: #FAF5EE;
            --ece-cream: #FFFDF9;
            --ece-sand: #EAD1AE;
            --ece-tile: #F7EFE3;
            --ece-espresso: #2B130D;
            --ece-clay: #8A4A24;
            --ece-copper: #D49A55;
            --ece-ink: #1C0E0A;
            --ece-muted: #6C564E;
            --ece-line: rgba(43, 19, 13, 0.14);
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            background-color: var(--ece-paper);
            color: var(--ece-ink);
        }
        .ece-panel {
            background-color: #FFFDF9;
            border: 1px solid var(--ece-line);
            border-radius: 26px;
            box-shadow: 0 8px 24px -16px rgba(43, 19, 13, 0.18);
        }
        .ece-spec-box {
            background-color: #F7EFE3;
            border-radius: 16px;
            padding: 0.9rem 1.15rem;
        }
        .ece-btn-espresso {
            background-color: #2B130D;
            color: #FFFDF9;
            font-weight: 700;
            border-radius: 9999px;
            transition: background-color 0.15s ease;
        }
        .ece-btn-espresso:hover {
            background-color: #150805;
        }
    </style>

    @php
        $fotosVehiculo = $publicacion->vehiculo->imagenes->where('Tipo', 'vehiculo');
        $primeraFoto = $fotosVehiculo->first() ? asset('storage/' . $fotosVehiculo->first()->URL) : 'https://via.placeholder.com/800x450?text=Sin+Imagen';
        $ultimaInspeccion = $publicacion->vehiculo->inspecciones->where('Resultado', 'aprobado')->last();
    @endphp

    <section class="ece-show py-8 sm:py-10">
        <article class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">

            <!-- Enlace de regreso -->
            <nav aria-label="Migas de pan">
                <a href="{{ route('catalogo.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-bold text-[#6C564E] hover:text-[#1C0E0A] transition">
                    <span>← Volver al catálogo</span>
                </a>
            </nav>

            <!-- BLOQUE SUPERIOR: FOTO (IZQUIERDA) + FICHA DE COMPRA (DERECHA) -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">

                <!-- Columna Izquierda: Imagen Principal y Miniaturas -->
                <article class="lg:col-span-7 ece-panel p-4 sm:p-5 flex flex-col justify-between">
                    <figure class="m-0">
                        <img id="foto-principal"
                             src="{{ $primeraFoto }}"
                             alt="{{ $publicacion->Titulo }}"
                             class="w-full h-72 sm:h-96 lg:h-[430px] object-cover rounded-2xl bg-[#F7EFE3]">
                        <figcaption class="mt-3 px-1 text-xs text-[#6C564E] font-medium">
                            Publicación #{{ $publicacion->PublicacionID }} · {{ $publicacion->Titulo }}
                        </figcaption>
                    </figure>

                    @if($fotosVehiculo->count() > 1)
                        <ul class="mt-4 pt-3 border-t border-[#2B130D]/10 flex items-center gap-2.5 overflow-x-auto m-0 p-0 list-none">
                            @foreach($fotosVehiculo as $img)
                                <li class="shrink-0">
                                    <a href="{{ asset('storage/' . $img->URL) }}"
                                       onclick="document.getElementById('foto-principal').src = this.href; return false;"
                                       class="block rounded-xl overflow-hidden border border-[#2B130D]/15 hover:border-[#8A4A24] transition">
                                        <img src="{{ asset('storage/' . $img->URL) }}"
                                             alt="Vista adicional del vehículo"
                                             class="w-20 h-14 object-cover">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>

                <!-- Columna Derecha: Estado, Título, Precio, Vendedor y Acción -->
                <aside class="lg:col-span-5 ece-panel p-6 sm:p-8 flex flex-col justify-between gap-6">
                    <header>
                        <!-- Píldoras superiores -->
                        <p class="flex flex-wrap items-center gap-2 m-0 mb-5">
                        <span class="rounded-full bg-[#EAD1AE] px-3.5 py-1 text-xs font-extrabold text-[#2B130D] capitalize">
                            {{ $publicacion->Estado === 'activa' ? 'En venta' : $publicacion->Estado }}
                        </span>

                            @if($ultimaInspeccion && $ultimaInspeccion->certificado)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100/80 px-3.5 py-1 text-xs font-bold text-emerald-800">
                                <span class="size-2 rounded-full bg-emerald-500"></span>
                                Verde · Apto para venta
                            </span>
                            @endif
                        </p>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1C0E0A] tracking-tight leading-tight">
                            {{ $publicacion->Titulo }}
                        </h1>

                        <p class="mt-2 text-sm text-[#6C564E] font-medium">
                            {{ $publicacion->vehiculo->Anio }}
                            <span class="mx-1.5">·</span>
                            {{ number_format($publicacion->vehiculo->Kilometraje) }} km
                            <span class="mx-1.5">·</span>
                            <span class="capitalize">{{ $publicacion->vehiculo->Transmision ?? 'No especificado' }}</span>
                        </p>

                        <!-- Precio de contado -->
                        <p class="mt-6 pt-6 border-t border-[#2B130D]/10 m-0">
                            <span class="block text-sm text-[#6C564E] font-medium mb-1">Precio de contado</span>
                            <strong class="text-3xl sm:text-4xl font-extrabold text-[#1C0E0A] tracking-tight">
                                ${{ number_format($publicacion->PrecioPublicado, 2) }}
                                <span class="text-sm font-bold text-[#1C0E0A]">MXN</span>
                            </strong>
                        </p>

                        <!-- Vendedor registrado -->
                        <p class="mt-6 pt-6 border-t border-[#2B130D]/10 m-0">
                            <span class="block text-sm text-[#6C564E] font-medium mb-1">Vendedor registrado</span>
                            <strong class="block text-base font-extrabold text-[#1C0E0A]">
                                {{ $publicacion->vehiculo->vendedor->Nombre }} {{ $publicacion->vehiculo->vendedor->Apellidos }}
                            </strong>
                            <span class="block text-xs text-[#6C564E] mt-0.5">
                            Miembro desde {{ \Carbon\Carbon::parse($publicacion->vehiculo->vendedor->FechaRegistro)->format('M Y') }}
                        </span>
                        </p>
                    </header>

                    <!-- Acciones de Compra y Favoritos -->
                    <footer aria-label="Acciones de la publicación" class="space-y-3">
                        @if($publicacion->Estado === 'activa')
                            @auth
                                @if(auth()->id() !== $publicacion->vehiculo->VendedorID)
                                    <a href="{{ route('compras.create', $publicacion->PublicacionID) }}"
                                       class="ece-btn-espresso w-full py-3.5 px-6 text-sm inline-flex items-center justify-center gap-2">
                                        <span>Iniciar Compra</span>
                                        <span>→</span>
                                    </a>
                                @else
                                    <p class="rounded-2xl bg-[#F7EFE3] px-4 py-3 text-center text-sm font-bold text-[#2B130D] m-0">
                                        Este vehículo te pertenece.
                                    </p>
                                @endif

                                <form action="{{ route('favoritos.toggle', $publicacion->VehiculoID) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-full border border-[#8A4A24]/30 bg-[#FFFDF9] hover:bg-[#F7EFE3] py-2.5 px-5 text-sm font-bold text-[#1C0E0A] transition cursor-pointer">
                                        {{ $esFavorito ? '♥ Guardado en Favoritos' : '♡ Guardar en Favoritos' }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                   class="ece-btn-espresso w-full py-3.5 px-6 text-sm inline-flex items-center justify-center gap-2">
                                    <span>Inicia sesión para comprar</span>
                                    <span>→</span>
                                </a>
                            @endauth
                        @else
                            <p class="rounded-2xl bg-[#F7EFE3] px-4 py-3 text-center text-sm font-extrabold text-[#6C564E] uppercase m-0">
                                Vehículo {{ $publicacion->Estado }}
                            </p>
                        @endif
                    </footer>
                </aside>

            </section>

            <!-- BLOQUE INFERIOR: ESPECIFICACIONES (IZQUIERDA) + CERTIFICADO (DERECHA) -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

                <!-- Especificaciones Técnicas + Descripción -->
                <article class="lg:col-span-7 ece-panel p-6 sm:p-8">
                    <h2 class="text-2xl font-extrabold text-[#1C0E0A] tracking-tight mb-5">
                        Especificaciones
                    </h2>

                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 m-0 p-0 list-none">
                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Marca</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A]">
                                {{ $publicacion->vehiculo->modelo->marca->Nombre }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Modelo</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A]">
                                {{ $publicacion->vehiculo->modelo->Nombre }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Año</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A]">
                                {{ $publicacion->vehiculo->Anio }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Kilometraje</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A]">
                                {{ number_format($publicacion->vehiculo->Kilometraje) }} km
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Transmisión</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A] capitalize">
                                {{ $publicacion->vehiculo->Transmision ?? 'No especificado' }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Combustible</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A] capitalize">
                                {{ $publicacion->vehiculo->Combustible ?? 'No especificado' }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Color</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A] capitalize">
                                {{ $publicacion->vehiculo->Color ?? 'No especificado' }}
                            </strong>
                        </li>

                        <li class="ece-spec-box">
                            <span class="block text-xs text-[#6C564E] font-medium mb-1">Número de serie (VIN)</span>
                            <strong class="text-base font-extrabold text-[#1C0E0A] break-all">
                                {{ $publicacion->vehiculo->VIN ?? 'Protegido' }}
                            </strong>
                        </li>
                    </ul>

                    @if($publicacion->Descripcion || $publicacion->vehiculo->Descripcion)
                        <section class="mt-6 pt-5 border-t border-[#2B130D]/10">
                            <h3 class="text-base font-extrabold text-[#1C0E0A] mb-2">Descripción del vendedor</h3>
                            <p class="text-sm text-[#6C564E] leading-relaxed m-0">
                                {!! nl2br(e($publicacion->Descripcion ?? $publicacion->vehiculo->Descripcion)) !!}
                            </p>
                        </section>
                    @endif
                </article>

                <!-- Certificado e Inspección Mecánica -->
                @if($ultimaInspeccion && $ultimaInspeccion->certificado)
                    <aside class="lg:col-span-5 ece-panel p-6 sm:p-8 space-y-4">
                        <header>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#8A4A24] mb-1.5">
                                Inspección verificada
                            </p>
                            <h2 class="text-2xl font-extrabold text-[#1C0E0A] tracking-tight">
                                Certificado y nota del mecánico
                            </h2>
                        </header>

                        <article class="ece-spec-box">
                            <p class="text-sm font-extrabold text-[#1C0E0A] m-0">
                                Certificado #{{ $ultimaInspeccion->certificado->Codigo }}
                            </p>
                            <p class="text-xs text-[#6C564E] mt-1 m-0">
                                Evaluado por {{ $ultimaInspeccion->mecanico->usuario->Nombre }} {{ $ultimaInspeccion->mecanico->usuario->Apellidos }}
                                (Cert. {{ $ultimaInspeccion->mecanico->NumeroCertificacion }})
                            </p>
                        </article>

                        @if($ultimaInspeccion->Observaciones)
                            <p class="text-sm text-[#4D342B] leading-relaxed m-0">
                                {{ $ultimaInspeccion->Observaciones }}
                            </p>
                        @endif

                        <p class="text-xs text-[#6C564E] pt-3 border-t border-[#2B130D]/10 m-0">
                            Kilometraje al inspeccionar: <strong>{{ number_format($ultimaInspeccion->KilometrajeInspeccion) }} km</strong>
                            · Válido hasta: <strong>{{ $ultimaInspeccion->certificado->FechaVencimiento ?? 'N/A' }}</strong>
                        </p>

                        @if($ultimaInspeccion->certificado->DocumentoURL)
                            <p class="pt-1 m-0">
                                <a href="{{ asset('storage/' . $ultimaInspeccion->certificado->DocumentoURL) }}"
                                   target="_blank"
                                   class="ece-btn-espresso inline-flex items-center justify-center px-5 py-2.5 text-xs sm:text-sm">
                                    Descargar PDF del certificado
                                </a>
                            </p>
                        @endif
                    </aside>
                @endif

            </section>

        </article>
    </section>
@endsection
