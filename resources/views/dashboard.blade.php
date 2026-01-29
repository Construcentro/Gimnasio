<x-admin-layout>
    <x-slot name="title">Panel Principal</x-slot>

    <div class="space-y-6">
        @if (auth()->user()->is_admin)
            <!-- Admin View -->
            <!-- Admin Quick Create User Card -->
            <div
                class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl border border-blue-500 p-6 shadow-xl shadow-blue-500/20">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">¡Hola, {{ auth()->user()->name }}! 👋</h3>
                            <p class="text-blue-100 text-sm">Gestiona tu gimnasio de forma eficiente hoy.</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.create') }}"
                            class="bg-white hover:bg-blue-50 text-blue-600 font-bold py-3 px-6 rounded-lg transition-all shadow-lg flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                </path>
                            </svg>
                            <span>Nuevo Usuario</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Usuarios Activos -->
                <div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-blue-500/50 transition-all">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Usuarios Activos</p>
                            <h3 class="text-3xl font-bold text-white mt-1">{{ \App\Models\User::where('status', 'active')->count() }}</h3>
                        </div>
                        <div class="p-3 bg-blue-500/10 rounded-lg text-blue-500 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Ingresos Hoy -->
                <div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-green-500/50 transition-all">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Ingresos Hoy</p>
                            <h3 class="text-3xl font-bold text-white mt-1">
                                ${{ number_format(\App\Models\Payment::whereDate('created_at', today())->sum('amount'), 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="p-3 bg-green-500/10 rounded-lg text-green-500 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Membresías Expirando -->
                <div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-red-500/50 transition-all">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Por Vencer (7 días)</p>
                            <h3 class="text-3xl font-bold text-white mt-1">{{ \App\Models\User::whereBetween('expiration_date', [now(), now()->addDays(7)])->count() }}</h3>
                        </div>
                        <div class="p-3 bg-red-500/10 rounded-lg text-red-500 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Conteo Asistencia Hoy -->
                @livewire('dashboard.attendance-stats')
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Payments -->
                <div class="bg-surface rounded-xl border border-gray-800 overflow-hidden">
                    <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-white">Pagos Recientes</h3>
                        <a href="{{ route('admin.payments.index') }}" class="text-primary text-xs font-bold hover:underline">Ver todos</a>
                    </div>
                    <div class="divide-y divide-gray-800">
                        @forelse(\App\Models\Payment::with('user')->latest()->take(5)->get() as $payment)
                            <div class="p-4 hover:bg-gray-800/30 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-white font-medium">{{ $payment->user?->name ?? 'Usuario Eliminado' }}</p>
                                        <p class="text-sm text-gray-400 capitalize">{{ str_replace('_', ' ', $payment->plan_type) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-primary font-bold">
                                            ${{ number_format($payment->amount ?? 0, 0, ',', '.') }}</p>
                                        <p class="text-xs text-gray-400">{{ $payment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">No hay pagos registrados</div>
                        @endforelse
                    </div>
                </div>

                <!-- Expiring Soon -->
                <div class="bg-surface rounded-xl border border-gray-800 overflow-hidden">
                    <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-white">Próximos Vencimientos</h3>
                        <a href="{{ route('admin.users.index') }}" class="text-primary text-xs font-bold hover:underline">Ver todos</a>
                    </div>
                    <div class="divide-y divide-gray-800">
                        @forelse(\App\Models\User::where('status', 'active')->whereNotNull('expiration_date')->orderBy('expiration_date')->take(5)->get() as $user)
                            <div class="p-4 hover:bg-gray-800/30 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-white font-medium">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-400">{{ $user->email }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium {{ $user->expiration_date->isPast() ? 'text-red-500' : ($user->expiration_date->diffInDays() <= 3 ? 'text-yellow-500' : 'text-gray-400') }}">
                                            {{ $user->expiration_date->format('d/m/Y') }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $user->expiration_date->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">No hay vencimientos próximos</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Attendance and Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Attendance Manager -->
                @livewire('attendance.attendance-manager')

                <!-- Quick Actions -->
                <div class="bg-surface rounded-xl border border-gray-800 p-6 flex flex-col justify-center">
                    <h3 class="text-lg font-bold text-white mb-4">Otras Acciones</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center p-4 rounded-xl bg-blue-600/10 hover:bg-blue-600 group transition-all border border-blue-500/20">
                            <svg class="w-6 h-6 text-blue-500 group-hover:text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span class="text-xs font-bold text-blue-500 group-hover:text-white">Nuevo Usuario</span>
                        </a>
                        <a href="{{ route('admin.payments.create') }}" class="flex flex-col items-center p-4 rounded-xl bg-orange-600/10 hover:bg-orange-600 group transition-all border border-orange-500/20">
                            <svg class="w-6 h-6 text-primary group-hover:text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs font-bold text-primary group-hover:text-white">Registrar Pago</span>
                        </a>
                        <a href="{{ route('admin.reports') }}" class="flex flex-col items-center p-4 rounded-xl bg-gray-800 hover:bg-gray-700 group transition-all border border-gray-700">
                            <svg class="w-6 h-6 text-gray-400 group-hover:text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-xs font-bold text-gray-400 group-hover:text-white">Reportes</span>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Member View (Non-Admin) -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-8">
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-white tracking-tight">¡Hola, {{ explode(' ', auth()->user()->name)[0] }}! 💪</h2>
                    <p class="text-gray-400 mt-2 text-lg">Tu progreso y estado de cuenta al día.</p>
                </div>
                <div class="flex gap-3 w-full lg:w-auto">
                    <a href="{{ route('profile.edit') }}"
                        class="flex-1 lg:flex-none justify-center bg-surface hover:bg-gray-800 text-white font-bold py-3 px-6 rounded-2xl flex items-center transition-all border border-gray-800 group shadow-xl">
                        <svg class="w-5 h-5 mr-2 text-primary group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Mi Perfil
                    </a>
                </div>
            </div>

            <!-- Member Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Subscription Status -->
                <div class="relative overflow-hidden bg-surface p-8 rounded-3xl border {{ auth()->user()->isActive() ? 'border-emerald-500/20' : 'border-red-500/20' }} shadow-xl group">
                    <div class="relative z-10">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4">Membresía</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl {{ auth()->user()->isActive() ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500' }} flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944V21m0-18.056c1.11 0 2.08.402 2.599 1M12 2.944c-1.11 0-2.08.402-2.599 1" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white uppercase tracking-tighter">
                                    {{ auth()->user()->isActive() ? 'Activa' : 'Vencida' }}
                                </h3>
                                @if(auth()->user()->expiration_date)
                                    <p class="text-xs text-gray-500 mt-1">Expira: <span class="font-bold text-gray-300">{{ auth()->user()->expiration_date->format('d/M/y') }}</span></p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Last Payment -->
                <div class="bg-surface p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-primary/30 transition-all group">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4">Último Pago</p>
                    @php $lastPayment = auth()->user()->payments()->latest()->first(); @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            @if($lastPayment)
                                <h3 class="text-2xl font-black text-white tracking-tighter">${{ number_format($lastPayment->amount, 0, ',', '.') }}</h3>
                                <p class="text-xs text-gray-500 mt-1">{{ $lastPayment->created_at->translatedFormat('d F, Y') }}</p>
                            @else
                                <h3 class="text-xl font-bold text-gray-600">Sin registros</h3>
                                <p class="text-xs text-gray-500 mt-1">Visita recepción</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Assistance -->
                <div class="bg-surface p-8 rounded-3xl border border-gray-800 shadow-xl group">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-4">Meta Mensual</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-orange-500/10 text-orange-500 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            @php
                                $monthlyAttendance = auth()->user()->attendances()->whereMonth('day', now()->month)->whereYear('day', now()->year)->count();
                                $goal = 20;
                                $percentage = min(($monthlyAttendance / $goal) * 100, 100);
                            @endphp
                            <h3 class="text-2xl font-black text-white tracking-tighter">{{ $monthlyAttendance }} <span class="text-xs text-gray-500 font-medium">Asistencias este mes</span></h3>
                            <div class="w-full bg-gray-800 h-1.5 rounded-full mt-2 overflow-hidden">
                                <div class="bg-orange-500 h-full rounded-full transition-all duration-1000 shadow-lg shadow-orange-500/50" style="width: {{ $percentage }}%"></div>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-1 font-bold">Meta: {{ $goal }} días</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Info Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Phys Info Card -->
                <div class="bg-surface rounded-3xl border border-gray-800 p-8 shadow-xl">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white flex items-center gap-3">
                            <span class="w-2 h-8 bg-primary rounded-full"></span>
                            Datos Biométricos
                        </h3>
                        <a href="{{ route('profile.edit') }}" class="text-[10px] font-bold text-primary uppercase tracking-widest hover:underline text-gray-400">Actualizar</a>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-dark/40 p-6 rounded-2xl border border-gray-800 transition-all hover:bg-dark/60">
                            <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Peso Corporal</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl text-white font-black tracking-tighter">{{ auth()->user()->weight ?? '--' }}</span>
                                <span class="text-sm font-bold text-gray-600">kg</span>
                            </div>
                        </div>
                        <div class="bg-dark/40 p-6 rounded-2xl border border-gray-800 transition-all hover:bg-dark/60">
                            <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Estatura</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl text-white font-black tracking-tighter">{{ auth()->user()->height ?? '--' }}</span>
                                <span class="text-sm font-bold text-gray-600">cm</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Motivation Card -->
                <div class="bg-gradient-to-br from-primary/10 via-surface to-orange-500/5 border border-primary/20 rounded-3xl p-10 relative overflow-hidden flex flex-col justify-center text-center shadow-2xl">
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-primary/20 rounded-3xl flex items-center justify-center mb-6 mx-auto transform rotate-12">
                            <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3 italic tracking-tight">"Entrena hoy, agradécelo mañana."</h3>
                        <p class="text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">Tu disciplina es lo único que se interpone entre tú y tus objetivos.</p>
                    </div>
                    <!-- Decorative element -->
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl"></div>
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
