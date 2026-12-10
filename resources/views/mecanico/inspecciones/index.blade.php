@extends('layouts.app')

@section('title', 'Inspecciones')

@section('content')
    <section class="mx-auto max-w-3xl p-6">
        <h1 class="text-2xl font-bold">Inspecciones del taller</h1>

        <ul class="mt-4 space-y-3">
            <li>
                <a class="underline" href="{{ route('inspecciones.create', 12) }}">Abrir formulario de inspección de ejemplo</a>
            </li>
            <li>
                <a class="underline" href="{{ route('reparaciones.edit', 1) }}">Abrir reparación de ejemplo</a>
            </li>
        </ul>
    </section>
@endsection
