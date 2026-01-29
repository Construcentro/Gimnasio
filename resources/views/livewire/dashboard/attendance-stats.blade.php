<div class="bg-surface p-6 rounded-xl border border-gray-800 shadow-lg group hover:border-purple-500/50 transition-all">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-gray-400 text-sm font-medium">Asistencia Hoy</p>
            <h3 class="text-3xl font-bold text-white mt-1 anim-fade-in" wire:key="attendance-count-{{ $count }}">
                {{ $count }}
            </h3>
        </div>
        <div class="p-3 bg-purple-500/10 rounded-lg text-purple-500 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                </path>
            </svg>
        </div>
    </div>
</div>