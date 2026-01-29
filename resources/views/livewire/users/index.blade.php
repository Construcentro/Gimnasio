<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-white">Gestión de Usuarios</h2>
        <a href="{{ route('admin.users.create') }}"
            class="bg-primary hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg shadow-lg shadow-orange-500/20 transition-all flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                </path>
            </svg>
            Nuevo Usuario
        </a>
    </div>

    <!-- Filters -->
    <div
        class="bg-surface p-4 rounded-xl border border-gray-800 flex flex-col md:flex-row gap-4 justify-between items-center">
        <div class="relative w-full md:w-96">
            <svg class="w-5 h-5 absolute left-3 top-3 text-gray-500" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por nombre, documento..."
                class="w-full bg-dark border border-gray-700 text-gray-300 rounded-lg pl-10 pr-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
        </div>

        <select wire:model.live="statusFilter"
            class="bg-dark border border-gray-700 text-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
            <option value="">Todos los estados</option>
            <option value="active">Activos</option>
            <option value="inactive">Inactivos</option>
            <option value="overdue">Vencidos</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-surface rounded-xl border border-gray-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-gray-400">
                <thead class="bg-gray-800/50 text-gray-300 uppercase text-xs font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Usuario</th>
                        <th class="px-6 py-4">Documento / Tel</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Vencimiento</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}" class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div
                                        class="h-10 w-10 rounded-full bg-gray-700 flex items-center justify-center text-primary font-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-white">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white">{{ $user->document ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $user->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'active' => 'bg-green-500/10 text-green-500 border-green-500/20',
                                        'inactive' => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
                                        'overdue' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    ];
                                    $statusLabels = [
                                        'active' => 'Activo',
                                        'inactive' => 'Inactivo',
                                        'overdue' => 'Vencido',
                                    ];

                                    $currentStatus = $user->status;
                                    if ($currentStatus === 'active' && $user->expiration_date && $user->expiration_date->isPast()) {
                                        $currentStatus = 'overdue';
                                    }
                                @endphp
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-medium border {{ $statusClasses[$currentStatus] ?? 'bg-gray-500/10 text-gray-500' }}">
                                    {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->expiration_date)
                                    <div class="{{ $user->expiration_date->isPast() ? 'text-red-400' : 'text-green-400' }}">
                                        {{ $user->expiration_date->format('d M, Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $user->expiration_date->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button wire:click="confirmAttendance({{ $user->id }})"
                                    class="text-gray-400 hover:text-green-500 transition-colors mx-1 inline-block"
                                    title="Marcar Asistencia">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </button>
                                <button wire:click="selectUser({{ $user->id }})"
                                    class="text-gray-400 hover:text-primary transition-colors mx-1 inline-block">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-gray-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Attendance Modal -->
    @if($showAttendanceModal && $attendanceUser)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div wire:click="closeAttendanceModal" class="fixed inset-0 bg-dark/80 backdrop-blur-sm transition-opacity"
                    aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div
                    class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-800">
                    <div class="p-6">
                        <div class="flex flex-col items-center mb-6">
                            <div
                                class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white text-center">Registrar Asistencia</h3>
                            <p class="text-gray-400 text-center text-sm mt-1">Para: <span
                                    class="text-white font-bold">{{ $attendanceUser->name }}</span></p>
                        </div>

                        <div class="bg-dark/50 p-4 rounded-xl border border-gray-800 mb-6 text-center">
                            @if(!$canMarkAttendance)
                                <p class="text-orange-500 font-medium flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg>
                                    {{ $attendanceMessage }}
                                </p>
                            @else
                                <p class="text-gray-300 font-medium">{{ $attendanceMessage }}</p>
                            @endif
                        </div>

                        <div class="flex gap-3">
                            <button wire:click="closeAttendanceModal"
                                class="flex-1 bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 rounded-xl transition-all">
                                Cancelar
                            </button>
                            @if($canMarkAttendance)
                                <button wire:click="markAttendance"
                                    class="flex-1 bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-orange-500/20">
                                    Confirmar
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Preview Modal -->
    @if($showPreviewModal && $selectedUser)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div wire:click="closePreview" class="fixed inset-0 bg-dark/80 backdrop-blur-sm transition-opacity"
                    aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div
                    class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-white">Vista Previa de Usuario</h3>
                            <button wire:click="closePreview" class="text-gray-500 hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="flex flex-col items-center mb-8">
                            <div
                                class="w-24 h-24 rounded-2xl bg-primary/10 flex items-center justify-center text-5xl font-bold text-primary mb-4 border border-primary/20">
                                {{ substr($selectedUser->name, 0, 1) }}
                            </div>
                            <h4 class="text-2xl font-bold text-white">{{ $selectedUser->name }}</h4>
                            <p class="text-gray-400">{{ $selectedUser->email }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-1">Estatura</p>
                                <p class="text-lg text-white font-bold">{{ $selectedUser->height ?? '--' }} <span
                                        class="text-xs text-gray-500">cm</span></p>
                            </div>
                            <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-1">Peso</p>
                                <p class="text-lg text-white font-bold">{{ $selectedUser->weight ?? '--' }} <span
                                        class="text-xs text-gray-500">kg</span></p>
                            </div>
                            <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-1">Rol</p>
                                <p class="text-white font-bold capitalize">{{ $selectedUser->role }}</p>
                            </div>
                            <div class="bg-dark/50 p-4 rounded-xl border border-gray-800">
                                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-1">Estado</p>
                                <p class="text-white font-bold capitalize">{{ $selectedUser->status }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('admin.users.edit', $selectedUser->slug) }}"
                                class="flex-1 bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-all text-center shadow-lg shadow-orange-500/20">
                                Editar Información
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>