<x-admin-layout>
    <x-slot name="title">Mi Perfil</x-slot>

    <div class="space-y-8">
        <!-- Profile Header Branding -->
        <div
            class="relative bg-gradient-to-br from-primary to-orange-700 rounded-3xl p-8 overflow-hidden shadow-2xl shadow-primary/20">
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                <div
                    class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border-4 border-white/30 text-white text-4xl font-black">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="text-center md:text-left">
                    <h2 class="text-3xl font-black text-white tracking-tight">{{ auth()->user()->name }}</h2>
                    <p class="text-orange-100 font-medium opacity-90">{{ auth()->user()->email }}</p>
                    <div class="mt-3 flex flex-wrap justify-center md:justify-start gap-2">
                        <span
                            class="px-3 py-1 bg-black/20 backdrop-blur-sm rounded-full text-[10px] font-bold text-white uppercase tracking-widest border border-white/10">
                            {{ auth()->user()->role }}
                        </span>
                        @if(auth()->user()->isActive())
                            <span
                                class="px-3 py-1 bg-emerald-500/20 backdrop-blur-sm rounded-full text-[10px] font-bold text-emerald-300 uppercase tracking-widest border border-emerald-500/20">
                                Membresía Activa
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Abstract background shape -->
            <div
                class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl">
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="xl:col-span-1 space-y-8">
                <div class="bg-surface rounded-3xl border border-gray-800 p-8 shadow-xl">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Seguridad y Privacidad
                    </h3>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6">
                        Mantén tu información actualizada para recibir avisos sobre tu membresía y asegurar tu cuenta.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 text-gray-300">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <span class="text-xs">Contraseña segura</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-300">
                            <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span class="text-xs">Email verificado</span>
                        </div>
                    </div>
                </div>

                <!-- Monthly Attendance Card -->
                <div
                    class="bg-gradient-to-br from-gray-800 to-surface rounded-3xl border border-gray-800 p-8 shadow-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-16 h-16 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    @php
                        $monthlyAttendance = auth()->user()->attendances()->whereMonth('day', now()->month)->whereYear('day', now()->year)->count();
                    @endphp
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Actividad Mensual</p>
                    <h4 class="text-4xl font-black text-white mb-2">{{ $monthlyAttendance }}</h4>
                    <p class="text-xs text-primary font-bold uppercase tracking-tighter italic">Asistencias en
                        {{ now()->translatedFormat('F') }}</p>

                    <div class="mt-6 w-full bg-gray-900 h-2 rounded-full overflow-hidden border border-gray-800">
                        <div class="bg-primary h-full rounded-full shadow-[0_0_10px_rgba(249,115,22,0.5)] transition-all duration-1000"
                            style="width: {{ min(($monthlyAttendance / 20) * 100, 100) }}%"></div>
                    </div>
                    <p class="text-[9px] text-gray-500 mt-2 font-medium tracking-wide">* Meta sugerida: 20 días/mes</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="xl:col-span-2 space-y-8">
                <!-- Profile Information -->
                <div class="bg-surface rounded-3xl border border-gray-800 shadow-xl overflow-hidden anim-slide-up">
                    <div class="p-8 border-b border-gray-800 bg-gray-800/20 flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight">Información de Perfil</h3>
                            <p class="text-sm text-gray-400">Actualiza tus datos de contacto y medidas físicas.</p>
                        </div>
                    </div>
                    <div class="p-8">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Password Update -->
                <div class="bg-surface rounded-3xl border border-gray-800 shadow-xl overflow-hidden anim-slide-up"
                    style="animation-delay: 100ms">
                    <div class="p-8 border-b border-gray-800 bg-gray-800/20 flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-orange-500/10 rounded-2xl flex items-center justify-center text-orange-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight">Cambiar Contraseña</h3>
                            <p class="text-sm text-gray-400">Asegúrate de usar una contraseña difícil de adivinar.</p>
                        </div>
                    </div>
                    <div class="p-8">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                @if(auth()->user()->is_admin)
                    <!-- Danger Zone -->
                    <div class="bg-surface rounded-3xl border border-red-500/20 shadow-xl overflow-hidden anim-slide-up"
                        style="animation-delay: 200ms">
                        <div class="p-8 border-b border-red-500/10 bg-red-500/5 flex items-center gap-4">
                            <div class="w-12 h-12 bg-red-500/10 rounded-2xl flex items-center justify-center text-red-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-red-500 tracking-tight">Zona de Peligro</h3>
                                <p class="text-sm text-red-500/60 font-medium">Configuración destructiva para
                                    administradores.</p>
                            </div>
                        </div>
                        <div class="p-8">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>