<x-guest-layout>
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-[calc(100vh-64px)] lg:py-0">
        <div
            class="w-full bg-surface rounded-2xl shadow-2xl border border-gray-800 sm:max-w-md xl:p-0 relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>

            <div class="p-6 space-y-4 md:space-y-6 sm:p-10 relative z-10">
                <div class="text-center">
                    <div
                        class="inline-flex items-center justify-center w-14 h-14 bg-primary/10 rounded-xl text-primary mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-black leading-tight tracking-tight text-white">
                        Restablecer Contraseña
                    </h1>
                    <p class="text-sm text-gray-400 mt-2 italic">
                        Crea una nueva contraseña segura para tu cuenta.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-4 md:space-y-6">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div>
                        <label for="email"
                            class="block mb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Correo
                            Electrónico</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                </svg>
                            </div>
                            <input id="email"
                                class="bg-dark border border-gray-700 text-white sm:text-sm rounded-xl focus:ring-primary focus:border-primary block w-full pl-10 p-3 outline-none transition-all placeholder-gray-600"
                                type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                                placeholder="tu@correo.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="block mb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Nueva
                            Contraseña</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password"
                                class="bg-dark border border-gray-700 text-white sm:text-sm rounded-xl focus:ring-primary focus:border-primary block w-full pl-10 p-3 outline-none transition-all placeholder-gray-600"
                                type="password" name="password" required placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation"
                            class="block mb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Confirmar
                            Contraseña</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password_confirmation"
                                class="bg-dark border border-gray-700 text-white sm:text-sm rounded-xl focus:ring-primary focus:border-primary block w-full pl-10 p-3 outline-none transition-all placeholder-gray-600"
                                type="password" name="password_confirmation" required placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="w-full text-white bg-primary hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-800 font-black rounded-xl text-sm px-5 py-3.5 text-center transition-all transform hover:-translate-y-0.5 shadow-xl shadow-primary/20 uppercase tracking-widest">
                        Restablecer Contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>