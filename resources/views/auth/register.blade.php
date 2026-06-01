<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrarse · Mini CRM</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
        <h1 class="text-2xl font-semibold text-slate-900 mb-4">Crear cuenta</h1>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Nombre completo</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Contraseña</label>
                <input type="password" name="password" required
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" />
            </div>

            <button type="submit" class="w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Registrar</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-700">Ingresa</a></p>
    </div>
</body>
</html>
