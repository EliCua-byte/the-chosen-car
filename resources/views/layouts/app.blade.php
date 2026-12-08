<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Chosen Car - Autos Seminuevos Certificados')</title>
    <!-- Tailwind CSS vía CDN para prototipado rápido en producción usa vite -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js para interactividad ligera en modales/dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-8">
                <a href="{{ route('catalogo.index') }}" class="text-xl font-bold tracking-wider text-amber-400">
                    THE CHOSEN CAR
                </a>
                <div class="hidden md:flex space-x-4">
                    <a href="{{ route('catalogo.index') }}" class="hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium">
                        Catálogo
                    </a>

                    @auth
                        {{-- Enlaces según Rol (Tabla: roles -> Nombre) --}}
                        @if(auth()->user()->rol->Nombre === 'vendedor')
                            <a href="{{ route('vehiculos.index') }}" class="hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium">
                                Mis Vehículos
                            </a>
                        @endif

                        @if(auth()->user()->rol->Nombre === 'mecanico')
                            <a href="{{ route('inspecciones.index') }}" class="hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium">
                                Taller / Inspecciones
                            </a>
                        @endif

                        @if(auth()->user()->rol->Nombre === 'admin')
                            <a href="{{ route('admin.catalogos') }}" class="hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium">
                                Administración
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Menú Derecho (Usuario / Auth) -->
            <div class="flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="text-sm hover:text-amber-400">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold px-4 py-2 rounded-md text-sm">
                        Registrarse
                    </a>
                @else
                    <a href="{{ route('favoritos.index') }}" class="text-sm hover:text-amber-400" title="Mis Favoritos">
                        ♥ Favoritos
                    </a>
                    <a href="{{ route('compras.index') }}" class="text-sm hover:text-amber-400">
                        Mis Compras
                    </a>

                    <!-- Dropdown Usuario -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-1 text-sm bg-slate-800 px-3 py-2 rounded-md">
                            <span>{{ auth()->user()->Nombre }}</span>
                            <span class="text-xs text-amber-400">({{ auth()->user()->rol->Nombre }})</span>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-1 z-50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 text-red-600">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<!-- Mensajes Flash de Sesión (Éxito / Error) -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif
</div>


<!-- Contenido Dinámico -->
<main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-slate-900 text-slate-400 text-center py-6 text-sm mt-auto">
    <p>&copy; {{ date('Y') }} The Chosen Car. Todos los vehículos pasan por inspección mecánica certificada.</p>
</footer>

@stack('scripts')
</body>
</html>
