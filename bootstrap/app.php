<?php

use Illuminate\Database\SQLiteDatabaseDoesNotExistException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $responderConJson = fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();
        $exceptions->shouldRenderJsonWhen($responderConJson);

        $exceptions->render(function (PDOException|SQLiteDatabaseDoesNotExistException $error, Request $request) use ($responderConJson): Response {
            $causa = $error->getPrevious() ?? $error;
            $estadoSql = (string) ($causa->errorInfo[0] ?? $causa->getCode());
            $codigoMySql = (int) ($causa->errorInfo[1] ?? 0);
            $falloDeConexion = $causa instanceof SQLiteDatabaseDoesNotExistException
                || str_starts_with($estadoSql, '08')
                || in_array($codigoMySql, [1040, 1044, 1045, 1049, 2002, 2003, 2005, 2006, 2013], true);

            $estadoHttp = $falloDeConexion ? 503 : 500;
            $mensaje = $falloDeConexion
                ? 'La base de datos no está disponible en este momento.'
                : 'No pudimos consultar la información solicitada.';

            if ($responderConJson($request)) {
                return response()->json(['message' => $mensaje], $estadoHttp);
            }

            return response()->view('errors.base-de-datos', ['mensaje' => $mensaje], $estadoHttp);
        });
    })->create();
