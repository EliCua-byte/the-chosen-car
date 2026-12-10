@extends('layouts.app')

@section('title', 'Iniciar sesión - El carro elegido')

@section('content')
    <section class="mx-auto my-10 max-w-md rounded-2xl border border-[#EAD1AE] bg-[#FFFDF9] p-6 shadow-sm sm:p-8"
             aria-labelledby="login-titulo">
        <h1 id="login-titulo" class="text-2xl font-bold text-[#2B130D]">Iniciar sesión</h1>

        <div class="mt-6 space-y-4">
            <div>
                <label for="email" class="mb-1 block text-sm font-semibold">Correo electrónico</label>
                <input id="email" type="email" autocomplete="off"
                       class="w-full rounded-lg border border-[#D8B990] bg-white px-3 py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8A4A24]">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-semibold">Contraseña</label>
                <input id="password" type="password" autocomplete="off"
                       class="w-full rounded-lg border border-[#D8B990] bg-white px-3 py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8A4A24]">
            </div>

            <button type="button" disabled aria-describedby="login-estado"
                    class="w-full rounded-lg bg-[#2B130D] px-4 py-2 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-60">
                Entrar
            </button>
            <p id="login-estado" class="text-sm text-[#6C564E]">La autenticación aún está en desarrollo.</p>
        </div>
    </section>
@endsection
