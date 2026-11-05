<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>The Chosen Car</title>
</head>
<body>
<form method="get" action="/registro">
    <button type="submit">
        Registrar automovil
    </button>
</form>
<h1>BUSCAR AUTOMOVILES</h1>
<form action="/buscar
" method="GET">
    <label for="marca"> MARCA: </label>
    <input type="text" name="marca" id="marca">

    <label for="anio"> AÑO: </label>
    <input type="number" name="anio" id="anio">

    <label for="precio"> PRECIO: </label>
    <input type="number" name="precio" id="precio">
    <button type="submit"> Buscar </button>

</form>
@foreach($automoviles as $vehiculo)
    <p>
        {{$vehiculo['marca']}}
    </p>
    <p>
        {{$vehiculo['anio']}}
    </p>
    <p>
        {{number_format($vehiculo['precio'], 2)}}
    </p>

@endforeach
</body>
</html>

