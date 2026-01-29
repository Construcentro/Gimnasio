<x-admin-layout>
    <x-slot name="title">Reportes y Estadísticas</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-bold text-white">Reportes y Estadísticas</h2>
                <p class="text-gray-400 mt-1">Resumen general del rendimiento del gimnasio</p>
            </div>
            <div class="flex space-x-3">
                <button
                    class="bg-green-600/10 hover:bg-green-600 text-green-500 hover:text-white border border-green-500/20 font-semibold py-2 px-4 rounded-lg flex items-center transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Excel
                </button>
                <a href="{{ route('admin.reports.pdf') }}" target="_blank"
                    class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white border border-red-500/20 font-semibold py-2 px-4 rounded-lg flex items-center transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                        </path>
                    </svg>
                    PDF
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div
                class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-primary/50 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Ingresos del Mes</h4>
                        <div class="text-2xl font-bold text-white mt-2">
                            ${{ number_format(\App\Models\Payment::whereMonth('created_at', now()->month)->sum('amount') ?? 0, 0, ',', '.') }}
                        </div>
                        <div
                            class="text-green-500 text-xs flex items-center mt-2 bg-green-500/10 w-fit px-2 py-1 rounded-full">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            +{{ rand(5, 20) }}%
                        </div>
                    </div>
                    <div
                        class="p-3 bg-green-500/10 rounded-lg text-green-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div
                class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-blue-500/50 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Usuarios Activos</h4>
                        <div class="text-2xl font-bold text-white mt-2">
                            {{ \App\Models\User::where('status', 'active')->count() }}</div>
                        <div class="text-gray-500 text-xs mt-2">Total: {{ \App\Models\User::count() }}</div>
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

            <div
                class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-red-500/50 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Membresías Vencidas</h4>
                        <div class="text-2xl font-bold text-white mt-2">
                            {{ \App\Models\User::where('status', 'overdue')->orWhere(function ($query) {
    $query->whereNotNull('expiration_date')->where('expiration_date', '<', now()); })->count() }}
                        </div>
                        <div class="text-red-500 text-xs mt-2 bg-red-500/10 w-fit px-2 py-1 rounded-full">Requieren
                            acción</div>
                    </div>
                    <div class="p-3 bg-red-500/10 rounded-lg text-red-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div
                class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-purple-500/50 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Nuevos Usuarios</h4>
                        <div class="text-2xl font-bold text-white mt-2">
                            {{ \App\Models\User::whereMonth('created_at', now()->month)->count() }}</div>
                        <div class="text-purple-500 text-xs mt-2 bg-purple-500/10 w-fit px-2 py-1 rounded-full">Este mes
                        </div>
                    </div>
                    <div
                        class="p-3 bg-purple-500/10 rounded-lg text-purple-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Chart Placeholder polished -->
            <div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg">
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-white text-lg font-bold">Resumen de Pagos Semanales</h4>
                    <select
                        class="bg-dark border border-gray-700 text-gray-400 text-xs rounded-lg px-2 py-1 outline-none">
                        <option>Últimos 30 días</option>
                        <option>Mes anterior</option>
                    </select>
                </div>
                <div class="h-64 flex items-end justify-between gap-3 px-4">
                    @php $heights = ['h-1/4', 'h-2/4', 'h-1/3', 'h-3/4', 'h-1/2', 'h-2/3', 'h-[90%]']; @endphp
                    @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $index => $day)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div
                                class="w-full bg-gray-800/50 rounded-t-lg {{ $heights[$index] }} hover:bg-primary transition-all cursor-pointer relative group">
                                <div
                                    class="absolute -top-10 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-all pointer-events-none">
                                    ${{ rand(50, 200) }}k
                                </div>
                            </div>
                            <span class="text-[10px] text-gray-500 font-bold uppercase">{{ $day }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Distribution Chart Placeholder -->
            <div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg">
                <h4 class="text-white text-lg font-bold mb-8">Distribución de Usuarios</h4>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400">Usuarios Premium</span>
                            <span class="text-white font-bold">65%</span>
                        </div>
                        <div class="w-full bg-gray-800 rounded-full h-2">
                            <div class="bg-primary h-2 rounded-full" style="width: 65%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400">Usuarios Básicos</span>
                            <span class="text-white font-bold">25%</span>
                        </div>
                        <div class="w-full bg-gray-800 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 25%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400">Cuentas Nuevas</span>
                            <span class="text-white font-bold">10%</span>
                        </div>
                        <div class="w-full bg-gray-800 rounded-full h-2">
                            <div class="bg-purple-500 h-2 rounded-full" style="width: 10%"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-8 p-4 bg-primary/5 border border-primary/10 rounded-lg">
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span class="text-primary font-bold">Tips:</span> La mayoría de tus ingresos provienen de
                        usuarios Premium. Considera lanzar una campaña para los usuarios Básicos.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>