<x-guest-layout>
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-[calc(100vh-64px)] lg:py-0">
        <div class="w-full bg-surface rounded-2xl shadow-2xl border border-gray-800 sm:max-w-md xl:p-0">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <div class="text-center">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-white md:text-2xl">
                        Únete a GymApp
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">Crea tu cuenta y comienza tu transformación</p>
                </div>

                <form class="space-y-4 md:space-y-6" action="{{ route('register') }}" method="POST">
                    @csrf
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-300">Nombre
                            completo</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="bg-dark border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5 outline-none transition-all"
                            placeholder="Juan Pérez" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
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
                    <div>
                        <label for="password_confirmation"
                            class="block mb-2 text-sm font-medium text-gray-300">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            placeholder="••••••••"
                            class="bg-dark border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2.5 outline-none transition-all"
                            required>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <button type="submit"
                        class="w-full text-white bg-primary hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-800 font-bold rounded-lg text-sm px-5 py-2.5 text-center transition-all transform hover:-translate-y-0.5 shadow-lg shadow-orange-500/20">
                        Crear Cuenta
                    </button>
                    <p class="text-sm font-light text-gray-400">
                        ¿Ya tienes una cuenta? <a href="{{ route('login') }}"
                            class="font-medium text-primary hover:underline">Inicia sesión aquí</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
