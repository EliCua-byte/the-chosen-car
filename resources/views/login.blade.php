@extends('layouts.app')

@section('title', 'Iniciar sesión - El carro elegido')

@section('content')
    <section class="mx-auto my-10 max-w-md rounded-2xl border border-[#EAD1AE] bg-[#FFFDF9] p-6 shadow-sm sm:p-8"
             aria-labelledby="login-titulo">
        <h1 id="login-titulo" class="text-2xl font-bold text-[#2B130D]">Iniciar sesión</h1>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-semibold">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required
                       class="w-full rounded-lg border border-[#D8B990] bg-white px-3 py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8A4A24]">
                @error('email')
                    <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-semibold">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="w-full rounded-lg border border-[#D8B990] bg-white px-3 py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8A4A24]">
                @error('password')
                    <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-[#2B130D] px-4 py-2 font-semibold text-white hover:bg-[#4D342B]">
                Entrar
            </button>
        </form>
    </section>
@endsection
