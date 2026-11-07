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
<form action="/buscar" method="GET" id="botonDeArriba">
    <button type="submit"> Buscar </button>
</form>
<select name="marcaSelecionada" form="botonDeArriba">
    @foreach($automoviles as $automovil)
        <option>
            {{$automovil->nombre}}
        </option>
    @endforeach
</select>

@isset($resultados)
    @foreach($resultados as $resultado)
        <article>
            <p>
                {{$resultado}}
            </p>
        </article>
    @endforeach
@endisset


</body>
</html>

