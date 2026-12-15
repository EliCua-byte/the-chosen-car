<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Vehiculo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class VehiculoController extends Controller
{
    public function index(Request $request): View
    {
        $vehiculos = $request->user()->vehiculos()
            ->with(['modelo.marca', 'imagenes', 'publicaciones'])
            ->orderByDesc('VehiculoID')
            ->paginate(12);

        return view('vendedor.vehicuos.index', compact('vehiculos'));
    }

    public function listado(): View
    {
        return view()->first(['vehiculos.index', 'vendedor.vehicuos.index'], ['vehiculos' => DatosVistaPrevia::autos()]);
    }

    public function create(): View
    {
        return $this->formulario(new Vehiculo);
    }

    public function store(Request $request): RedirectResponse
    {
        $vehiculo = $request->user()->vehiculos()->make();
        $this->guardar($vehiculo, $this->validarDatos($request, $vehiculo));

        return to_route('vehiculos.show', $vehiculo)->with('estado', 'Vehículo registrado.');
    }

    public function show(Request $request, int $vehiculo): View
    {
        $vehiculo = $request->user()->vehiculos()->with(['modelo.marca', 'imagenes'])->findOrFail($vehiculo);

        return view('vendedor.vehicuos.show', compact('vehiculo'));
    }

    public function edit(Request $request, int $vehiculo): View
    {
        $vehiculo = $request->user()->vehiculos()->findOrFail($vehiculo);
        abort_unless($vehiculo->esEditable(), 409, 'El estado actual del vehículo impide editarlo.');

        return $this->formulario($vehiculo);
    }

    public function update(Request $request, int $vehiculo): RedirectResponse
    {
        $vehiculo = $request->user()->vehiculos()->findOrFail($vehiculo);
        abort_unless($vehiculo->esEditable(), 409, 'El estado actual del vehículo impide editarlo.');
        $this->guardar($vehiculo, $this->validarDatos($request, $vehiculo));

        return to_route('vehiculos.show', $vehiculo)->with('estado', 'Vehículo actualizado.');
    }

    public function destroy(Request $request, int $vehiculo): RedirectResponse
    {
        $fotos = DB::transaction(function () use ($request, $vehiculo): array {
            $registro = $request->user()->vehiculos()->lockForUpdate()->findOrFail($vehiculo);
            $tieneInspecciones = DB::table('inspecciones')->where('VehiculoID', $vehiculo)->exists();

            if (! $registro->esEditable() || $tieneInspecciones || $registro->publicaciones()->exists()) {
                throw ValidationException::withMessages([
                    'vehiculo' => 'El estado o el historial de este vehículo impide eliminarlo.',
                ]);
            }

            $fotos = $registro->imagenes()->pluck('URL')
                ->filter(fn (string $ruta): bool => str_starts_with($ruta, "vehiculos/{$vehiculo}/"))
                ->all();
            $registro->imagenes()->delete();
            DB::table('favoritos')->where('VehiculoID', $vehiculo)->delete();
            $registro->delete();

            return $fotos;
        });

        if ($fotos !== [] && ! Storage::disk('public')->delete($fotos)) {
            report(new \RuntimeException("No se pudieron eliminar las fotos del vehículo {$vehiculo}."));
        }

        return to_route('vehiculos.index')->with('estado', 'Vehículo eliminado.');
    }

    private function formulario(Vehiculo $vehiculo): View
    {
        $marcas = Marca::query()->with('modelo')->orderBy('Nombre')->get();

        return view('vendedor.vehicuos.create', compact('vehiculo', 'marcas'));
    }

    private function validarDatos(Request $request, Vehiculo $vehiculo): array
    {
        $vin = $request->input('VIN');
        if (is_string($vin)) {
            $request->merge(['VIN' => strtoupper($vin)]);
        }

        $vinUnico = Rule::unique('vehiculos', 'VIN');
        if ($vehiculo->exists) {
            $vinUnico->ignore($vehiculo);
        }

        return $request->validate([
            'ModeloID' => ['required', 'integer', Rule::exists('modelos', 'ModeloID')],
            'Anio' => ['required', 'integer', 'min:1886', 'max:'.(now()->year + 1)],
            'Kilometraje' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'VIN' => ['nullable', 'string', 'regex:/^[A-Z0-9]{11,17}$/D', $vinUnico],
            'Color' => ['nullable', 'string', 'max:40'],
            'Transmision' => ['nullable', Rule::in(['automatica', 'manual'])],
            'Combustible' => ['nullable', Rule::in(['gasolina', 'diesel', 'hibrido', 'electrico'])],
            'Precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'Descripcion' => ['nullable', 'string', 'max:3000'],
            'imagenes' => [$vehiculo->exists ? 'nullable' : 'required', 'array', 'min:1', 'max:3'],
            'imagenes.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'ModeloID.exists' => 'Selecciona un modelo del catálogo.',
            'VIN.unique' => 'Este VIN ya está registrado.',
            'VIN.regex' => 'El VIN debe tener entre 11 y 17 letras o números.',
            'imagenes.required' => 'Sube al menos una fotografía.',
        ]);
    }

    private function guardar(Vehiculo $vehiculo, array $datos): void
    {
        $imagenes = Arr::pull($datos, 'imagenes', []) ?? [];
        $rutasGuardadas = [];

        try {
            DB::transaction(function () use ($vehiculo, $datos, $imagenes, &$rutasGuardadas): void {
                if ($vehiculo->exists) {
                    $vehiculo = Vehiculo::query()->where('VendedorID', $vehiculo->VendedorID)
                        ->lockForUpdate()->findOrFail($vehiculo->getKey());
                    abort_unless($vehiculo->esEditable(), 409, 'El estado actual del vehículo impide editarlo.');
                }

                $vehiculo->fill($datos)->save();

                foreach ($imagenes as $imagen) {
                    $ruta = $imagen->store('vehiculos/'.$vehiculo->getKey(), 'public');
                    if ($ruta === false) {
                        throw ValidationException::withMessages(['imagenes' => 'No se pudo guardar la fotografía.']);
                    }

                    $rutasGuardadas[] = $ruta;
                    $vehiculo->imagenes()->create(['URL' => $ruta, 'Tipo' => 'vehiculo']);
                }
            });
        } catch (Throwable $error) {
            if ($rutasGuardadas !== [] && ! Storage::disk('public')->delete($rutasGuardadas)) {
                report(new \RuntimeException('No se pudieron limpiar las fotografías de un guardado fallido.'));
            }

            if ($error instanceof UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['VIN' => 'Este VIN ya está registrado.']);
            }

            throw $error;
        }
    }

    public function buscar(Request $request): View
    {
        $marcas = DatosVistaPrevia::marcas();
        $marca = $marcas->firstWhere('Nombre', $request->query('marcaSelecionada'));

        return view('buscar', [
            'automoviles' => $marcas->map(fn (object $marca) => (object) ['nombre' => $marca->Nombre]),
            'modelos' => collect($marca->modelos ?? [])->map(fn (object $modelo) => (object) ['MODELO' => $modelo->Nombre]),
        ]);
    }

    public function registro(Request $request): View|JsonResponse
    {
        $marcas = DatosVistaPrevia::marcas();

        if ($request->has('Marca')) {
            $marca = $marcas->firstWhere('MarcaID', $request->query('Marca'));
            $modelos = collect($marca->modelos ?? [])->map(fn (object $modelo) => [
                'ModeloID' => $modelo->ModeloID,
                'nombre' => $modelo->Nombre,
            ]);

            return response()->json($modelos);
        }

        return view('registrar', [
            'marcas' => $marcas->map(fn (object $marca) => (object) [
                'MarcaID' => $marca->MarcaID,
                'nombre' => $marca->Nombre,
            ]),
        ]);
    }

    public function guardarRegistro(Request $request): Response
    {
        return $this->pendiente();
    }

    //
    public function validacion(Request $request) {
        $vehiculoValidado = $request->validate([
            'Modelo' => 'required|max:50|string',
            'anio' => 'required|integer|min:1990|max:2026',
            'precio' => 'required|numeric|gt:100000',
            'VIN' => 'required|string|min:11|max:17',
            'Kilometraje'=> 'required|integer|min:10000|max:999999',
            'color' => 'required|string',
            'Transmision' => 'required|string',
            'Combustible' => 'required|string',
            'Descripcion' => 'required|string|min:1|max:1000',

        ], [
            'modelo.required' => 'El campo modelo es obligatorio',
            'anio.required' => 'El campo anio es obligatorio',
            'precio.required' => 'El campo precio es obligatorio',
            'marca.max' => 'La marca no puede superar los 30 caracteres.',
            'anio.min' => 'El año debe ser igual o posterior a 1990.',
            'precio.gt' => 'El precio debe ser mayor que $10,000.'
        ]);

        //dd($vehiculoValidado);

        return $this->vehiculoValido($vehiculoValidado);
    }
    private function vehiculoValido(array $vehiculo) {
        DB::table('vehiculos')->insert([
            'VendedorID' => 1,
            'ModeloID' => $vehiculo['Modelo'],
            'anio' => $vehiculo['anio'],
            'VIN' => $vehiculo['VIN'],
            'Kilometraje' => $vehiculo['Kilometraje'],
            'Color' => $vehiculo['color'],
            'Transmision' => $vehiculo['Transmision'],
            'Combustible' => $vehiculo['Combustible'],
            'Precio' => $vehiculo['precio'],
            'Descripcion' => $vehiculo['Descripcion'],
            ]);
    }

    // FILTRA MEDIANTE LAS QUERYS DEL USUARIO EL AUTO SOLICITADO
    public function buscarQuery(request $request) {
        $marcaQ = $request->query('marcaSelecionada', null);
        $coincidence = DB::table('marcas')->select('nombre')->get();

        if ($marcaQ != null) {
            $modelos = DB::table('marcas')
                ->join('modelos', 'marcas.MarcaID', '=', 'modelos.MarcaID')
                ->select( 'modelos.nombre AS MODELO')
                ->where('marcas.nombre', '=', $marcaQ )
                ->get();
            return view('buscar', [
                'automoviles' => $coincidence,
                'modelos' => $modelos
            ]);
        } else {
            return view('buscar', ['automoviles' => $coincidence]);
        }

    }
    public function buscarParaRegistro(Request $request) {
        // el usuario seleciona una opcion y es escuchada por le navegador
        $marca = $request->query('Marca', null);
        // busca todas las marcas y las muestra en el navegador
        $buscamos = DB::table("marcas")->select('nombre', 'MarcaID')->get();
        // cuando el usuario selecciona una opcion deja de ser null y ejecuta el codigo
        if ($marca != null) {
            // consulta en base al id de la marca que el usuario selecciono
            $modelos = DB::table('modelos')
                ->Join('marcas', 'modelos.MarcaID', '=', 'marcas.MarcaID')
                ->select('modelos.nombre', 'modelos.ModeloID')
                ->where('modelos.MarcaID','=',$marca)
                ->get();
            // envia una respuesta json al navegador
            return response()->json($modelos);
        } else{
            // mientras el usuario no seleccione nada el

            return view('registrar', [
                "marcas" => $buscamos
            ]);
        }



    }
}
