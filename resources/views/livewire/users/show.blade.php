<x-admin-layout>
    <x-slot name="title">Perfil de {{ $user->name }}</x-slot>

    <div class="space-y-6">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.users.index') }}"
                    class="group flex items-center justify-center w-10 h-10 bg-gray-800 hover:bg-primary rounded-lg transition-all">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-400">ID del Usuario: #{{ $user->id }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.edit', $user->slug) }}"
                    class="px-4 py-2 rounded-lg font-bold transition-all bg-blue-500/10 text-blue-500 border border-blue-500/20 hover:bg-blue-600 hover:text-white flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Editar Perfil
                </a>
                <button wire:click="toggleStatus"
                    class="px-4 py-2 rounded-lg font-bold transition-all flex items-center {{ $user->status === 'active' ? 'bg-red-500/10 text-red-500 border border-red-500/20 hover:bg-red-600 hover:text-white' : 'bg-green-500/10 text-green-500 border border-green-500/20 hover:bg-green-600 hover:text-white' }}">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($user->status === 'active')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        @endif
                    </svg>
                    {{ $user->status === 'active' ? 'Desactivar' : 'Activar' }}
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Sidebar: User Identity -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Profile Card -->
                <div class="bg-surface p-8 rounded-2xl border border-gray-800 shadow-xl relative overflow-hidden">
                    <!-- Background Decoration -->
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-primary/10 rounded-full blur-3xl"></div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="relative">
                            <div
                                class="w-32 h-32 rounded-2xl bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center text-5xl font-bold text-primary shadow-2xl border border-gray-700">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div
                                class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full border-4 border-surface {{ $user->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                            </div>
                        </div>

                        <h3 class="mt-6 text-2xl font-bold text-white">{{ $user->name }}</h3>
                        <p class="text-gray-400">{{ $user->email }}</p>

                        <div class="mt-4 flex flex-wrap justify-center gap-2">
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-full border border-primary/20 uppercase tracking-wider">
                                {{ $user->role }}
                            </span>
                            <span
                                class="px-3 py-1 bg-gray-800 text-gray-400 text-xs font-bold rounded-full border border-gray-700 uppercase tracking-wider">
                                {{ $user->status }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 space-y-4 border-t border-gray-800 pt-8">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 text-sm">Documento</span>
                            <span class="text-white font-medium">{{ $user->document ?? '---' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 text-sm">Teléfono</span>
                            <span class="text-white font-medium">{{ $user->phone ?? '---' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 text-sm">Miembro desde</span>
                            <span class="text-white font-medium">{{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Physical Stats Card -->
                <div class="bg-surface p-6 rounded-2xl border border-gray-800 shadow-xl">
                    <h4 class="text-white font-bold mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Datos Físicos
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest text-center">Peso
                            </p>
                            <p class="text-xl text-white font-bold mt-1 text-center">{{ $user->weight ?? '--' }} <span
                                    class="text-xs text-gray-500">kg</span></p>
                        </div>
                        <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest text-center">
                                Estatura</p>
                            <p class="text-xl text-white font-bold mt-1 text-center">{{ $user->height ?? '--' }} <span
                                    class="text-xs text-gray-500">cm</span></p>
                        </div>
                    </div>
                    <div class="mt-4 p-4 bg-primary/5 border border-primary/10 rounded-xl">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Género:</span>
                            <span class="text-white capitalize">{{ $user->gender ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between text-sm mt-2">
                            <span class="text-gray-400">Fecha Nac:</span>
                            <span
                                class="text-white">{{ $user->birth_date ? $user->birth_date->format('d/m/Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Status & Membership Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        class="bg-surface p-6 rounded-2xl border border-gray-800 shadow-xl flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Vencimiento</p>
                            <p
                                class="text-lg font-bold {{ $user->expiration_date && $user->expiration_date->isPast() ? 'text-red-500' : 'text-white' }}">
                                {{ $user->expiration_date ? $user->expiration_date->format('d \d\e F, Y') : 'Sin suscripción' }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="bg-surface p-6 rounded-2xl border border-gray-800 shadow-xl flex items-center space-x-4">
                        <div
                            class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center text-green-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Pagado</p>
                            <p class="text-lg font-bold text-white">
                                ${{ number_format($user->payments->sum('amount'), 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="bg-surface p-6 rounded-2xl border border-gray-800 shadow-xl">
                    <h4 class="text-white font-bold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Información de Emergencia
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Contacto</p>
                                <p class="text-white">{{ $user->emergency_contact ?? 'No especificado' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Teléfono Emergencia
                                </p>
                                <p class="text-white">{{ $user->emergency_phone ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Condiciones Médicas /
                                Alergias</p>
                            <p class="text-white text-sm mt-1 leading-relaxed">
                                {{ $user->medical_conditions ?? 'Ninguna registrada' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment History Table -->
                <div class="bg-surface rounded-2xl border border-gray-800 shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                        <h4 class="text-white font-bold">Historial de Pagos</h4>
                        <a href="{{ route('admin.payments.create') }}"
                            class="text-primary text-sm font-bold hover:underline">Nuevo Pago +</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-gray-400">
                            <thead class="bg-gray-800/50 text-gray-400 uppercase text-[10px] font-bold tracking-widest">
                                <tr>
                                    <th class="px-6 py-4">Monto</th>
                                    <th class="px-6 py-4">F. Inicio</th>
                                    <th class="px-6 py-4">F. Vencimiento</th>
                                    <th class="px-6 py-4">Método</th>
                                    <th class="px-6 py-4">Fecha Reg.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse ($payments as $payment)
                                    <tr class="hover:bg-gray-800/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-white font-bold">${{ number_format($payment->amount, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ $payment->start_date->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-sm border border-gray-700 px-2 py-1 rounded bg-dark/50">{{ $payment->end_date->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="px-6 py-4 capitalize text-sm">{{ $payment->payment_method }}</td>
                                        <td class="px-6 py-4 text-xs">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            No se han registrado pagos para este usuario.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>