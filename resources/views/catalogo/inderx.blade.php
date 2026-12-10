@extends('layouts.app')

@section('title', 'Catálogo de Autos Certificados')

@section('content')
    <!-- Barra Lateral de Filtros -->
    <aside>
        <h2>Filtrar Vehículos</h2>

        <form action="{{ route('catalogo.index') }}" method="GET">
            <p>
                <label for="q">Buscar:</label><br>
                <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ej. Civic, SUV, Sedán...">
            </p>

            <p>
                <label for="marca_id">Marca:</label><br>
                <select id="marca_id" name="marca_id">
                    <option value="">Todas las marcas</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->MarcaID }}" {{ request('marca_id') == $marca->MarcaID ? 'selected' : '' }}>
                            {{ $marca->Nombre }}
                        </option>
                    @endforeach
                </select>
            </p>

            <p>
                <label for="transmision">Transmisión:</label><br>
                <select id="transmision" name="transmision">
                    <option value="">Cualquiera</option>
                    <option value="automatica" {{ request('transmision') == 'automatica' ? 'selected' : '' }}>Automática</option>
                    <option value="manual" {{ request('transmision') == 'manual' ? 'selected' : '' }}>Manual</option>
                </select>
            </p>

            <p>
                <label for="combustible">Combustible:</label><br>
                <select id="combustible" name="combustible">
                    <option value="">Cualquiera</option>
                    <option value="gasolina" {{ request('combustible') == 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                    <option value="diesel" {{ request('combustible') == 'diesel' ? 'selected' : '' }}>Diésel</option>
                    <option value="hibrido" {{ request('combustible') == 'hibrido' ? 'selected' : '' }}>Híbrido</option>
                    <option value="electrico" {{ request('combustible') == 'electrico' ? 'selected' : '' }}>Eléctrico</option>
                </select>
            </p>

            <p>
                <label for="precio_max">Precio Máximo ($):</label><br>
                <input type="number" id="precio_max" name="precio_max" value="{{ request('precio_max') }}" placeholder="Ej. 350000">
            </p>

            <p>
                <button type="submit">Aplicar Filtros</button>
                <a href="{{ route('catalogo.index') }}">Limpiar</a>
            </p>
        </form>
    </aside>

    <hr>

    <!-- Listado de Resultados -->
    <section>
        <h1>Vehículos Disponibles ({{ $publicaciones->total() }})</h1>

        @if($publicaciones->isEmpty())
            <p>No se encontraron vehículos con los filtros seleccionados.</p>
        @else
            @foreach($publicaciones as $pub)
                <article>
                    @php
                        $foto = $pub->vehiculo->imagenes->first();
                    @endphp

                    <img src="{{ $foto ? asset('storage/' . $foto->URL) : 'https://via.placeholder.com/400x250?text=Sin+Foto' }}"
                         alt="{{ $pub->Titulo }}" width="320">

                    <p><small>✓ Certificado</small></p>

                    <p>
                        <strong>{{ $pub->vehiculo->modelo->marca->Nombre }} • {{ $pub->vehiculo->Anio }}</strong>
                    </p>

                    <h3>{{ $pub->Titulo }}</h3>

                    <ul>
                        <li>Kilometraje: {{ number_format($pub->vehiculo->Kilometraje) }} km</li>
                        <li>Transmisión: {{ ucfirst($pub->vehiculo->Transmision) }}</li>
                        <li>Combustible: {{ ucfirst($pub->vehiculo->Combustible) }}</li>
                    </ul>

                    <p>
                        <strong>Precio:</strong> ${{ number_format($pub->PrecioPublicado, 2) }}
                    </p>

                    <p>
                        <a href="{{ route('catalogo.show', $pub->PublicacionID) }}">Ver auto</a>
                    </p>

                    @auth
                        <form action="{{ route('favoritos.toggle', $pub->VehiculoID) }}" method="POST">
                            @csrf
                            <button type="submit" title="Guardar en favoritos">♥ Favorito</button>
                        </form>
                    @endauth

                    <hr>
                </article>
            @endforeach

            <!-- Paginación -->
            <div>
                {{ $publicaciones->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection
