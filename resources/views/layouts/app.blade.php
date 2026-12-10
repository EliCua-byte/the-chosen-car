<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'El carro elegido - Autos Seminuevos Certificados')</title>
        <!-- Tailwind CSS vía CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <!-- Alpine.js para interactividad ligera -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            html, body {
                background-color: #FAF5EE;
                color: #1C0E0A;
                overflow-x: clip;
            }
        </style>
    </head>
    <body class="bg-[#FAF5EE] text-[#1C0E0A] flex flex-col min-h-screen">

        <!-- Header + Navbar Fijo (Sticky) - 0 divs -->
        <header class="sticky top-0 z-50 w-full bg-[#FAF5EE]/95 backdrop-blur-md border-b border-[#2B130D]/12">
            <nav aria-label="Navegación principal" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

                <!-- Izquierda: Logo + Enlaces Principales -->
                <ul class="flex items-center gap-4 lg:gap-7 m-0 p-0 list-none">
                    <li>
                        <a href="{{ route('catalogo.index') }}" class="inline-flex items-center gap-2.5 shrink-0">
                    <span class="grid size-10 place-items-center rounded-xl bg-[#2B130D] text-[#D49A55] text-base font-bold shadow-xs">
                        🚗
                    </span>
                            <span class="text-lg sm:text-xl font-extrabold tracking-tight text-[#1C0E0A]">
                        El carro <span class="text-[#8A4A24]">elegido</span>
                    </span>
                        </a>
                    </li>

                    <li class="hidden md:block">
                        <a href="{{ route('catalogo.index') }}"
                           class="px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                            Catálogo
                        </a>
                    </li>

                    @auth
                        <li class="hidden md:block">
                            <a href="{{ route('favoritos.index') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                                <span>♡ Favoritos</span>
                                <span class="rounded-full bg-[#EAD1AE] px-2 py-0.5 text-xs font-extrabold text-[#2B130D]">
                            {{ auth()->user()->favoritos_count ?? (auth()->user()->favoritos->count() ?? 0) }}
                        </span>
                            </a>
                        </li>

                        @if(auth()->user()->rol->Nombre === 'vendedor')
                            <li class="hidden md:block">
                                <a href="{{ route('vehiculos.index') }}"
                                   class="px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                                    Mis Vehículos
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->rol->Nombre === 'mecanico')
                            <li class="hidden md:block">
                                <a href="{{ route('inspecciones.index') }}"
                                   class="px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                                    Taller / Inspecciones
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->rol->Nombre === 'admin')
                            <li class="hidden md:block">
                                <a href="{{ route('admin.catalogos') }}"
                                   class="px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                                    Administración
                                </a>
                            </li>
                        @endif
                    @else
                        <li class="hidden md:block">
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-sm font-bold text-[#1C0E0A] hover:bg-[#EAD1AE]/50 transition">
                                <span>♡ Favoritos</span>
                                <span class="rounded-full bg-[#EAD1AE] px-2 py-0.5 text-xs font-extrabold text-[#2B130D]">0</span>
                            </a>
                        </li>
                    @endauth
                </ul>

                <!-- Derecha: Iniciar Sesión + Píldora Vendedor / Mecánico o Menú de Usuario -->
                <ul class="flex items-center gap-3 sm:gap-5 m-0 p-0 list-none shrink-0">
                    @guest
                        <li>
                            <a href="{{ route('login') }}"
                               class="text-sm font-bold text-[#1C0E0A] hover:text-[#8A4A24] transition whitespace-nowrap">
                                Iniciar sesión
                            </a>
                        </li>

                        <li>
                    <span class="inline-flex items-center rounded-full border border-[#D49A55]/50 bg-[#F5E6D0] p-1 text-xs sm:text-sm font-bold text-[#2B130D] shadow-2xs">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 hover:bg-[#EAD1AE] transition">
                            <span>🚗</span>
                            <span>Vendedor</span>
                        </a>
                        <span class="h-4 w-px bg-[#2B130D]/15"></span>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 hover:bg-[#EAD1AE] transition">
                            <span>⚙</span>
                            <span>Mecánico</span>
                        </a>
                    </span>
                        </li>
                    @else
                        <li class="hidden sm:block">
                            <a href="{{ route('compras.index') }}"
                               class="text-sm font-bold text-[#1C0E0A] hover:text-[#8A4A24] transition">
                                Mis Compras
                            </a>
                        </li>

                        <li x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                    type="button"
                                    class="inline-flex items-center gap-2 rounded-full border border-[#2B130D]/15 bg-[#F5E6D0] px-4 py-2 text-xs sm:text-sm font-bold text-[#2B130D] hover:bg-[#EAD1AE] transition cursor-pointer">
                                <span>{{ auth()->user()->Nombre }}</span>
                                <span class="rounded-full bg-[#2B130D] px-2 py-0.5 text-[11px] font-extrabold text-[#D49A55]">
                            {{ auth()->user()->rol->Nombre }}
                        </span>
                            </button>

                            <menu x-show="open"
                                  @click.away="open = false"
                                  x-cloak
                                  class="absolute right-0 mt-2 w-48 rounded-2xl border border-[#2B130D]/15 bg-[#FFFDF9] text-[#1C0E0A] shadow-lg py-1.5 z-50 m-0 list-none">
                                <li class="md:hidden">
                                    <a href="{{ route('favoritos.index') }}"
                                       class="block px-4 py-2 text-sm font-semibold hover:bg-[#FAF5EE]">
                                        ♡ Favoritos
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="block w-full text-left px-4 py-2 text-sm font-bold text-red-700 hover:bg-[#FAF5EE] cursor-pointer">
                                            Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </menu>
                        </li>
                    @endguest
                </ul>

            </nav>
        </header>

        <!-- Mensajes Flash de Sesión (Éxito / Error) -->
        @if(session('success') || session('error'))
            <aside class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
                @if(session('success'))
                    <p class="rounded-2xl border border-emerald-700/20 bg-emerald-100/80 text-emerald-950 px-4 py-3 text-sm font-semibold shadow-2xs" role="alert">
                        {{ session('success') }}
                    </p>
                @endif

                @if(session('error'))
                    <p class="rounded-2xl border border-red-700/20 bg-red-100/80 text-red-950 px-4 py-3 text-sm font-semibold shadow-2xs" role="alert">
                        {{ session('error') }}
                    </p>
                @endif
            </aside>
        @endif

        <!-- Contenido Dinámico -->
        <main class="flex-grow w-full">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="w-full bg-[#240F0A] text-amber-100/75 border-t border-white/10 py-6 px-4 text-center text-xs sm:text-sm mt-auto">
            <p>&copy; {{ date('Y') }} El carro elegido. Todos los vehículos pasan por inspección mecánica certificada.</p>
        </footer>

        @stack('scripts')
    </body>
</html>
