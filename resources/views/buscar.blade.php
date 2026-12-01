<form action="/buscar" method="GET">

    <label>Selecciona una marca:</label>
    <select name="marcaSelecionada">
        <option value="">Selecciona una marca</option>

        @foreach($automoviles as $automovil)
            <option value="{{ $automovil->nombre }}"{{ request('marcaSelecionada') == $automovil->nombre ? 'selected' : '' }}>
                {{ $automovil->nombre }}
            </option>
        @endforeach
    </select>

    <label>Selecciona un modelo:</label>
    <select name="modeloSeleccionado">
        <option value="">Selecciona un modelo</option>

        @isset($modelos)
            @foreach($modelos as $modelo)
                <option value="{{ $modelo->MODELO }}"{{request("modeloSeleccionado") == $modelo->MODELO? "selected" : ''}}>
                    {{ $modelo->MODELO}}
                </option>
            @endforeach
        @endisset
    </select>

    <button type="submit">Buscar</button>
</form>
