<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar vehículo</title>
</head>
<body>

<h1>Registrar vehículo</h1>

<form method="POST" action="/registro">
    @csrf
    <label for="anio"> Año </label>
    <input type="number" name="anio" id="anio" value="{{old("anio")}}" required>
    @error('anio')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="precio"> Precio </label>
    <input type="number" name="precio" id="precio" value="{{old("precio")}}" required>
    @error('precio')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="VIN"> VIN DEL AUTO </label>
    <input type="text" name="VIN" id="VIN" value="{{old("VIN")}}">
    @error('VIN')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="Kilometraje"> kilometraje </label>
    <input type="number" name="Kilometraje" id="Kilometraje" value="{{old('Kilometraje')}}">
    @error('Kilometraje')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="color"> color </label>
    <input type="text" name="color" id="color" value="{{old('color')}}">
    @error('color')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="Transmision"> Tranmision </label>
    <input type="text" name="Transmision" id="Transmision" value="{{old('Transmision')}}">
    @error('Transmision')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="Combustible"> Combustible </label>
    <input type="text" name="Combustible" id="Combustible" value="{{old('Combustible')}}">
    @error('Combustible')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="Descripcion"> </label>
    <textarea name="Descripcion" id="Descripcion"></textarea>
    @error('Descripcion')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

<select name="Marca" id="selectMarca">
    <option value=""> seleciona un modelo </option>
        @foreach( $marcas as $marca )
            <option value="{{$marca->MarcaID}}">
                {{$marca->nombre}}
            </option>
        @endforeach
</select>
<select name="Modelo" id="selectModelo">
        <option value="">
            Seleciona una marca
        </option>
</select>

<script>
    const selectMarca = document.getElementById('selectMarca');
    const selectModelo = document.getElementById('selectModelo');

    selectMarca.addEventListener('change', function (e) {
        console.log("si me escuhaaaaaa")
        const MarcaID = e.target.value;
        fetch(`/registro?Marca=${MarcaID}`)
            .then( respuesta => respuesta.json())
            .then( modelos => {
                selectModelo.innerHTML = "";
                modelos.forEach(
                    modelo => {
                        const option = document.createElement("option")
                        option.value = modelo.ModeloID
                        option.textContent = modelo.nombre
                        selectModelo.appendChild(option)
                    }
                )
            })
            .catch(error => {console.error(error)})
    })

</script>

    <button type="submit">
        Registrar vehículo
    </button>
</form>

</body>
</html>
