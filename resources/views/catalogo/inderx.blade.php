@extends('layouts.app')

@section('title', 'Catálogo de autos')

@section('content')
    <style>
        html, body {
            background-color: #FAF5EE !important;
            overflow-x: clip;
        }
        .ece-catalog {
            --ece-paper: #FAF5EE;
            --ece-cream: #FFFDF9;
            --ece-sand: #EAD1AE;
            --ece-sand-soft: #F3E5D0;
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
        .ece-hero {
            background:
                radial-gradient(circle at 82% 45%, rgba(138, 74, 36, 0.35), transparent 52%),
                linear-gradient(105deg, #240F0A 0%, #34160E 55%, #1E0D09 100%);
            border-radius: 28px;
            color: #FFFDF9;
        }
        .ece-pill-badge {
            background-color: rgba(255, 253, 249, 0.08);
            border: 1px solid rgba(212, 154, 85, 0.35);
            color: #E7B77B;
        }
        .ece-btn-copper {
            background-color: #D49A55;
            color: #1E0C08;
            font-weight: 800;
            border-radius: 16px;
            transition: filter 0.15s ease;
        }
        .ece-btn-copper:hover {
            filter: brightness(1.06);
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
        .ece-filter-input {
            background-color: #FFFDF9;
            border: 1px solid var(--ece-line);
            border-radius: 9999px;
            color: var(--ece-ink);
            font-size: 0.875rem;
            font-weight: 600;
            min-height: 2.75rem;
            padding: 0.5rem 1rem;
            width: 100%;
        }
        .ece-filter-input:focus {
            outline: 2px solid #8A4A24;
            outline-offset: 1px;
        }
        .ece-card {
            background-color: #FFFDF9;
            border: 1px solid var(--ece-line);
            border-radius: 24px;
            overflow: hidden;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .ece-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -12px rgba(43, 19, 13, 0.18);
        }
    </style>

    <!-- DIV 1/5 -->
    <div class="ece-catalog pb-12">
        <!-- DIV 2/5 -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-12">

            <!-- HERO PRINCIPAL CON BUSCADOR -->
            <section class="ece-hero p-7 sm:p-12 lg:p-14 shadow-lg">
                <header class="max-w-2xl">
                <span class="ece-pill-badge inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.14em] mb-6">
                    ✦ Compra con confianza
                </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.06] text-white">
                        Tu próximo auto,<br>sin sorpresas.
                    </h1>

                    <p class="mt-4 text-base sm:text-lg text-amber-50/80 max-w-lg leading-relaxed">
                        Autos revisados de punta a punta. Conoce su estado real antes de tomar el volante.
                    </p>

                    <form action="{{ route('catalogo.index') }}" method="GET"
                          class="mt-8 bg-[#FFFDF9] rounded-2xl p-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shadow-xl max-w-xl">
                        <!-- DIV 3/5 -->
                        <div class="flex items-center gap-3 px-3 flex-1">
                            <span class="text-[#6C564E] text-lg">⌕</span>
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Busca marca, modelo o año"
                                   class="w-full bg-transparent border-0 text-sm font-medium text-[#1C0E0A] placeholder:text-[#6C564E] focus:outline-none py-2.5">
                        </div>
                        <button type="submit" class="ece-btn-copper px-6 py-3 text-sm cursor-pointer shrink-0">
                            Buscar autos
                        </button>
                    </form>
                </header>

                <footer class="mt-10 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                    <ul class="flex flex-wrap items-center gap-6 text-xs sm:text-sm font-semibold text-amber-50/90">
                        <li class="inline-flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-emerald-400"></span>
                            Excelente estado
                        </li>
                        <li class="inline-flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-amber-400"></span>
                            Con detalles menores
                        </li>
                    </ul>

                    <aside class="bg-[#FFFDF9] text-[#1C0E0A] rounded-2xl px-4 py-3 flex items-center gap-3 shadow">
                    <span class="grid size-10 place-items-center rounded-full bg-[#F3E5D0] text-[#8A4A24] font-bold">
                        ✓
                    </span>
                        <p class="text-xs leading-snug">
                            <strong class="block font-extrabold text-[#1C0E0A]">Revisión de 150 puntos</strong>
                            <span class="text-[#6C564E]">Transparencia de verdad</span>
                        </p>
                    </aside>
                </footer>
            </section>

            <!-- ENCABEZADO DEL CATÁLOGO + BANNER VENDEDOR + FILTROS + TARJETAS -->
            <section id="catalogo-listado" class="space-y-6">
                <header>
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#8A4A24] mb-1">
                        Encuentra el indicado
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1C0E0A]">
                        Autos que sí conocemos
                    </h2>
                    <p class="text-sm text-[#6C564E] mt-1">
                        <strong>{{ $publicaciones->total() }}</strong> vehículos disponibles.
                    </p>
                </header>

                <aside class="rounded-2xl bg-[#EAD1AE] border border-[#2B130D]/15 px-5 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <span class="flex items-center gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#2B130D] text-[#EAD1AE] text-lg font-bold">
                        🚗
                    </span>
                    <span>
                        <strong class="block font-extrabold text-[#1C0E0A] text-base">¿También quieres vender un auto?</strong>
                        <span class="block text-xs sm:text-sm text-[#4D342B]">
                            Publica tu vehículo verificado y conecta con compradores reales.
                        </span>
                    </span>
                </span>
                    <a href="{{ route('login') }}" class="ece-btn-espresso px-5 py-2.5 text-sm inline-flex items-center gap-2 shrink-0">
                        Vender mi auto <span>→</span>
                    </a>
                </aside>

                <form action="{{ route('catalogo.index') }}" method="GET"
                      class="rounded-3xl bg-[#FFFDF9] border border-[#2B130D]/12 p-4 sm:p-5 shadow-xs">
                    <fieldset class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                        <label class="block">
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#8A4A24] mb-1.5 px-2">
                            Buscar
                        </span>
                            <input type="text" name="q" value="{{ request('q') }}"
                                   placeholder="Ej. Civic, SUV..." class="ece-filter-input">
                        </label>

                        <label class="block">
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#8A4A24] mb-1.5 px-2">
                            Marca
                        </span>
                            <select name="marca_id" class="ece-filter-input">
                                <option value="">Todas las marcas</option>
                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->MarcaID }}" {{ request('marca_id') == $marca->MarcaID ? 'selected' : '' }}>
                                        {{ $marca->Nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="block">
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#8A4A24] mb-1.5 px-2">
                            Transmisión
                        </span>
                            <select name="transmision" class="ece-filter-input">
                                <option value="">Cualquiera</option>
                                <option value="automatica" {{ request('transmision') == 'automatica' ? 'selected' : '' }}>Automática</option>
                                <option value="manual" {{ request('transmision') == 'manual' ? 'selected' : '' }}>Manual</option>
                            </select>
                        </label>

                        <label class="block">
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#8A4A24] mb-1.5 px-2">
                            Combustible
                        </span>
                            <select name="combustible" class="ece-filter-input">
                                <option value="">Cualquiera</option>
                                <option value="gasolina" {{ request('combustible') == 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                                <option value="diesel" {{ request('combustible') == 'diesel' ? 'selected' : '' }}>Diésel</option>
                                <option value="hibrido" {{ request('combustible') == 'hibrido' ? 'selected' : '' }}>Híbrido</option>
                                <option value="electrico" {{ request('combustible') == 'electrico' ? 'selected' : '' }}>Eléctrico</option>
                            </select>
                        </label>

                        <label class="block">
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#8A4A24] mb-1.5 px-2">
                            Precio Máximo ($)
                        </span>
                            <input type="number" name="precio_max" value="{{ request('precio_max') }}"
                                   placeholder="Ej. 350000" class="ece-filter-input">
                        </label>
                    </fieldset>

                    <!-- DIV 4/5 -->
                    <div class="mt-4 pt-3 border-t border-[#2B130D]/10 flex flex-wrap items-center justify-between gap-3">
                    <span class="flex flex-wrap items-center gap-2">
                        <button type="submit" class="ece-btn-espresso px-5 py-2 text-xs sm:text-sm cursor-pointer">
                            Aplicar Filtros
                        </button>
                        <a href="{{ route('catalogo.index') }}"
                           class="rounded-full border border-[#2B130D]/20 px-4 py-2 text-xs sm:text-sm font-bold text-[#2B130D] hover:bg-[#EAD1AE]/40 transition">
                            Limpiar
                        </a>
                    </span>

                        <span class="rounded-full border border-[#2B130D]/20 bg-[#FAF5EE] px-4 py-1.5 text-xs font-bold text-[#1C0E0A]">
                        ♡ Total encontrados: {{ $publicaciones->total() }}
                    </span>
                    </div>
                </form>

                @if($publicaciones->isEmpty())
                    <article class="ece-card p-12 text-center">
                        <p class="text-[#6C564E] text-base font-semibold">
                            No se encontraron vehículos con los filtros seleccionados.
                        </p>
                    </article>
                @else
                    <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($publicaciones as $pub)
                            <li class="ece-card flex flex-col justify-between">
                                <article>
                                    <figure class="relative h-56 bg-[#F3E5D0] overflow-hidden m-0">
                                        @php
                                            $foto = $fotosPorVehiculo->get($pub->VehiculoID)?->first();
                                        @endphp
                                        @if($foto)
                                            <img src="{{ asset('storage/' . $foto->URL) }}"
                                                 alt="{{ $pub->Titulo }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <p class="m-0 grid h-full place-items-center text-sm font-medium text-[#6C564E]">Sin foto disponible</p>
                                        @endif

                                        @if($pub->CodigoCertificado !== null)
                                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 rounded-full bg-[#FFFDF9]/95 px-3 py-1 text-xs font-bold text-emerald-800 shadow-sm">
                                                <span class="size-2 rounded-full bg-emerald-500"></span>
                                                Certificado
                                            </span>
                                        @endif

                                        @auth
                                            <form action="{{ route('favoritos.toggle', $pub->VehiculoID) }}" method="POST" class="absolute top-3 right-3">
                                                @csrf
                                                <button type="submit"
                                                        title="Guardar en favoritos"
                                                        class="grid size-10 place-items-center rounded-full bg-[#FFFDF9]/95 text-[#2B130D] hover:text-red-600 shadow-sm transition cursor-pointer">
                                                    ♡
                                                </button>
                                            </form>
                                        @endauth
                                    </figure>

                                    <header class="p-6">
                                        <p class="flex items-center justify-between gap-2 m-0">
                                        <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#8A4A24]">
                                            {{ $pub->vehiculo->modelo->marca->Nombre }}
                                        </span>
                                            <span class="rounded-lg bg-[#F3E5D0] px-2.5 py-0.5 text-xs font-extrabold text-[#2B130D]">
                                            {{ $pub->vehiculo->Anio }}
                                        </span>
                                        </p>

                                        <h3 class="mt-1.5 text-xl font-extrabold text-[#1C0E0A] tracking-tight line-clamp-1">
                                            {{ $pub->Titulo }}
                                        </h3>

                                        <p class="mt-2 text-xs sm:text-sm text-[#6C564E] font-medium">
                                            {{ number_format($pub->vehiculo->Kilometraje) }} km
                                            <span class="mx-1.5">•</span>
                                            <span class="capitalize">{{ $pub->vehiculo->Transmision }}</span>
                                            <span class="mx-1.5">•</span>
                                            <span class="capitalize">{{ $pub->vehiculo->Combustible }}</span>
                                        </p>
                                    </header>
                                </article>

                                <footer class="px-6 py-4 border-t border-[#2B130D]/10 bg-[#FAF5EE]/60 flex items-center justify-between gap-3">
                                    <p class="m-0">
                                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#6C564E]">Precio</span>
                                        <strong class="text-xl font-extrabold text-[#1C0E0A]">
                                            ${{ number_format($pub->PrecioPublicado, 2) }}
                                        </strong>
                                    </p>

                                    <a href="{{ route('catalogo.show', $pub->PublicacionID) }}"
                                       class="ece-btn-espresso px-4 py-2.5 text-xs sm:text-sm inline-flex items-center gap-1.5">
                                        Ver auto <span>→</span>
                                    </a>
                                </footer>
                            </li>
                        @endforeach
                    </ul>

                    <!-- DIV 5/5 -->
                    <div class="mt-8">
                        {{ $publicaciones->withQueryString()->links() }}
                    </div>
                @endif
            </section>

        </div>

        <!-- SECCIÓN SEMÁFORO DE INSPECCIÓN -->
        <section class="mt-16 bg-[#EAD1AE] border-y border-[#2B130D]/12 py-14 px-4 sm:px-6 lg:px-8">
            <article class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <header class="lg:col-span-5">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#8A4A24] mb-2">
                        Una decisión clara
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1C0E0A] tracking-tight leading-tight">
                        El semáforo que te cuenta todo.
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-[#4D342B] leading-relaxed">
                        Traducimos una inspección técnica completa en una calificación simple. Sin letras pequeñas, sin vueltas.
                    </p>
                </header>

                <ul class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5 m-0 p-0 list-none">
                    <li class="rounded-3xl bg-[#FFFDF9] p-6 border-t-4 border-emerald-500 shadow-xs">
                    <span class="grid size-10 place-items-center rounded-full bg-emerald-100 text-emerald-700 font-bold mb-4">
                        ✓
                    </span>
                        <h3 class="text-lg font-extrabold text-[#1C0E0A]">Verde: excelente</h3>
                        <p class="mt-2 text-sm text-[#6C564E] leading-relaxed">
                            Mecánica, carrocería e interiores en gran estado. Listo para muchos kilómetros.
                        </p>
                    </li>

                    <li class="rounded-3xl bg-[#FFFDF9] p-6 border-t-4 border-amber-400 shadow-xs">
                    <span class="grid size-10 place-items-center rounded-full bg-amber-100 text-amber-700 font-bold mb-4">
                        ✦
                    </span>
                        <h3 class="text-lg font-extrabold text-[#1C0E0A]">Amarillo: detallitos</h3>
                        <p class="mt-2 text-sm text-[#6C564E] leading-relaxed">
                            Funciona muy bien, con detalles estéticos o de uso menor que conocerás antes de comprar.
                        </p>
                    </li>
                </ul>
            </article>
        </section>
    </div>
@endsection
