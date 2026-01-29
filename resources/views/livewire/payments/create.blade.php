<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.payments.index') }}" class="text-gray-500 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <h2 class="text-3xl font-bold text-white">Registrar Nuevo Pago</h2>
    </div>

    <div class="bg-surface p-8 rounded-xl border border-gray-800 shadow-xl grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Left Column: User Selection -->
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Buscar Cliente</label>
                <div class="relative">
                    <input wire:model.live.debounce.300ms="searchUser" type="text"
                        class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Escribe el nombre...">

                    @if (strlen($searchUser) > 0 && !$selectedUserId)
                        <div
                            class="absolute z-10 w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg shadow-lg max-h-48 overflow-auto">
                            @forelse($users as $user)
                                <button wire:click="selectUser({{ $user->id }})" wire:key="user-suggest-{{ $user->id }}"
                                    class="w-full text-left px-4 py-3 hover:bg-primary/20 hover:text-primary transition-colors flex justify-between items-center group">
                                    <span class="text-gray-300 group-hover:text-white">{{ $user->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $user->document }}</span>
                                </button>
                            @empty
                                <div class="px-4 py-3 text-gray-500 text-sm">No se encontraron usuarios</div>
                            @endforelse
                        </div>
                    @endif
                </div>
                @error('selectedUserId')
                    <span class="text-red-500 text-sm mt-1">Selecciona un usuario</span>
                @enderror

                @if ($selectedUserId)
                    <div
                        class="mt-4 p-4 bg-primary/10 border border-primary/20 rounded-lg flex items-center justify-between">
                        <div>
                            <div class="text-xs text-primary uppercase tracking-wider font-bold">Cliente Seleccionado
                            </div>
                            <div class="text-lg text-white font-medium">{{ $this->searchUser }}</div>
                        </div>
                        <button wire:click="$set('selectedUserId', null); $set('searchUser', '')"
                            class="text-gray-500 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-gray-800">
                <label class="block text-sm font-medium text-gray-400 mb-2">Comprobante (Opcional)</label>
                <input type="file" wire:model="proofFile" class="block w-full text-sm text-gray-400
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-gray-700 file:text-white
                  hover:file:bg-gray-600
                " />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Observaciones</label>
                <textarea wire:model="notes" rows="3"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none"></textarea>
            </div>
        </div>

        <!-- Right Column: Payment Details -->
        <div class="space-y-6 bg-dark/50 p-6 rounded-lg border border-gray-800">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Plan</label>
                <select wire:model.live="planType"
                    class="w-full bg-surface border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                    <option value="daily">Día(s) Personalizado</option>
                    <option value="weekly">Semanal ($20.000)</option>
                    <option value="biweekly">Quincenal ($35.000)</option>
                    <option value="monthly">Mensual ($60.000)</option>
                </select>
                @error('planType')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            @if ($planType === 'daily')
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Cantidad de Días</label>
                    <input wire:model.live="customDays" type="number" min="1"
                        class="w-full bg-surface border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                    @error('customDays')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Inicio</label>
                    <input wire:model.live="startDate" type="date"
                        class="w-full bg-surface border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                    @error('startDate')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Fin</label>
                    <input wire:model="endDate" type="date" disabled
                        class="w-full bg-black/20 border border-gray-700 text-gray-500 rounded-lg px-4 py-3 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Método de Pago</label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" wire:click="$set('paymentMethod', 'cash')"
                        class="px-4 py-2 rounded-lg border {{ $paymentMethod === 'cash' ? 'border-primary bg-primary/20 text-white' : 'border-gray-700 text-gray-400 hover:border-gray-500' }} transition-all text-center text-sm font-medium">
                        Efectivo
                    </button>
                    <button type="button" wire:click="$set('paymentMethod', 'transfer')"
                        class="px-4 py-2 rounded-lg border {{ $paymentMethod === 'transfer' ? 'border-primary bg-primary/20 text-white' : 'border-gray-700 text-gray-400 hover:border-gray-500' }} transition-all text-center text-sm font-medium">
                        Transferencia
                    </button>
                </div>
                @error('paymentMethod')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="pt-6 border-t border-gray-800 flex items-center justify-between">
                <div class="text-right">
                    <div class="text-xs text-gray-500">Total a Pagar</div>
                    <div class="text-3xl font-bold text-green-400">${{ number_format($amount, 0) }}</div>
                </div>

                <button wire:click="save" wire:loading.attr="disabled"
                    class="bg-primary hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove>Confirmar Pago</span>
                    <span wire:loading>Procesando...</span>
                </button>
            </div>
        </div>
    </div>
</div>