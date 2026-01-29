<div class="bg-surface rounded-xl border border-gray-800 p-6 shadow-xl relative">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <h3 class="text-xl font-bold text-white">Marcar Asistencia</h3>
    </div>

    @if ($message)
        <div class="mb-4 p-4 rounded-xl flex items-center gap-3 anim-fade-in {{ $messageType === 'success' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-orange-500/10 text-orange-400 border border-orange-500/20' }}">
            @if($messageType === 'success')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @else
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            @endif
            <span class="text-sm font-medium">{{ $message }}</span>
            <button wire:click="$set('message', '')" class="ml-auto opacity-50 hover:opacity-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <div class="relative">
        <div class="flex items-center bg-dark border border-gray-700 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-primary transition-all">
            <span class="pl-4 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por nombre o documento..."
                class="w-full bg-transparent border-none text-white px-4 py-4 outline-none placeholder-gray-600 font-medium">
            
            @if($selectedUser)
                <div class="pr-2">
                    <button wire:click="markAttendance"
                        class="bg-primary hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg shadow-lg shadow-orange-500/20 transition-all active:scale-95 whitespace-nowrap">
                        Confirmar
                    </button>
                </div>
            @endif
        </div>

        @if (count($users) > 0 && !$selectedUser)
            <div class="absolute z-20 w-full mt-2 bg-surface border border-gray-700 rounded-xl shadow-2xl overflow-y-auto max-h-60 anim-fade-in">
                @foreach($users as $user)
                    <button wire:click="selectUser({{ $user->id }})" wire:key="attendance-user-{{ $user->id }}"
                        class="w-full flex items-center justify-between p-4 hover:bg-gray-800 transition-colors border-b border-gray-800/50 last:border-0 group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-primary font-bold group-hover:bg-primary group-hover:text-white transition-all">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="text-left">
                                <p class="text-white font-bold">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 uppercase tracking-wider">{{ $user->document ?? 'Sin doc.' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            @if($user->isActive())
                                <span class="px-2 py-1 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold rounded uppercase border border-emerald-500/20">Pago al día</span>
                            @else
                                <span class="px-2 py-1 bg-red-500/10 text-red-500 text-[10px] font-bold rounded uppercase border border-red-500/20">Vencido</span>
                            @endif
                            <svg class="w-5 h-5 text-gray-600 group-hover:text-primary transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </button>
                @endforeach
            </div>
        @elseif(strlen($search) > 0 && count($users) == 0 && !$selectedUser)
            <div class="absolute z-20 w-full mt-2 bg-surface border border-gray-700 rounded-xl p-4 text-center text-gray-500 italic shadow-xl">
                No se encontraron usuarios coincidentes
            </div>
        @endif
    </div>
    
    <div class="mt-4 flex items-center justify-between">
        <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Busca un cliente para registrar su entrada
        </p>
        <div wire:loading wire:target="search" class="text-primary">
            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>
</div>
