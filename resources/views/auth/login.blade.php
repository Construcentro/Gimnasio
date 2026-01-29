<x-guest-layout>
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-[calc(100vh-64px)] lg:py-0">
        <div class="w-full bg-surface rounded-2xl shadow-2xl border border-gray-800 sm:max-w-md xl:p-0">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <div class="text-center">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-white md:text-2xl">
                        Bienvenido de vuelta
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">Ingresa a tu cuenta para continuar</p>
                </div>

                <form class="space-y-4 md:space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-300">Tu correo</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="bg-dark border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5 outline-none transition-all"
                            placeholder="nombre@ejemplo.com" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-300">Contraseña</label>
                        <input type="password" name="password" id="password" placeholder="••••••••"
                            class="bg-dark border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5 outline-none transition-all"
                            required>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="remember" name="remember" type="checkbox"
                                    class="w-4 h-4 border border-gray-700 rounded bg-dark focus:ring-3 focus:ring-primary">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="remember" class="text-gray-400">Recordarme</label>
                            </div>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-primary hover:underline">¿Olvidaste tu contraseña?</a>
                        @endif
                    </div>
                    <button type="submit"
                        class="w-full text-white bg-primary hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-800 font-bold rounded-lg text-sm px-5 py-2.5 text-center transition-all transform hover:-translate-y-0.5 shadow-lg shadow-orange-500/20">
                        Iniciar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
