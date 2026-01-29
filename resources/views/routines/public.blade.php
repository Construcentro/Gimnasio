@php
    $layout = auth()->check() ? 'app-layout' : 'guest-layout';
@endphp

<x-dynamic-component :component="$layout">
    <div class="bg-gradient-to-b from-dark to-black min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4">
                    Rutinas de <span class="text-primary">Entrenamiento</span>
                </h1>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto italic">
                    Encuentra la rutina perfecta para tu nivel y objetivos. Diseñadas para maximizar tus resultados.
                </p>
            </div>

            @if ($routines->isEmpty())
                <div class="text-center py-20 bg-surface rounded-3xl border border-gray-800 shadow-xl">
                    <div
                        class="w-16 h-16 bg-gray-900 rounded-2xl flex items-center justify-center text-gray-700 mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 uppercase tracking-widest">No hay rutinas disponibles</h3>
                    <p class="text-gray-500">Pronto agregaremos nuevos planes de entrenamiento diseñados para ti.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($routines as $routine)
                        <div
                            class="bg-surface rounded-3xl border border-gray-800 overflow-hidden hover:border-primary transition-all duration-500 group relative shadow-2xl hover:shadow-primary/10">
                            <!-- Background Decoration -->
                            <div
                                class="absolute -top-10 -right-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors">
                            </div>

                            <div class="h-56 relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/20 to-transparent z-10"></div>
                                @if($routine->media_path && $routine->media_type === 'image')
                                    <img src="{{ Storage::url($routine->media_path) }}" alt="{{ $routine->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=800&auto=format&fit=crop"
                                        alt=""
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @endif
                                <div class="absolute bottom-4 left-6 z-20 flex items-center gap-2">
                                    <span
                                        class="px-3 py-1 bg-primary text-white text-[10px] font-black rounded-lg uppercase tracking-widest shadow-lg shadow-primary/20">
                                        {{ $routine->level }}
                                    </span>
                                    <span
                                        class="px-3 py-1 bg-surface/80 backdrop-blur-md text-gray-300 text-[10px] font-bold rounded-lg uppercase tracking-widest border border-gray-700">
                                        {{ $routine->duration ?? '45-60 min' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-8 relative z-10">
                                <h3
                                    class="text-2xl font-black text-white mb-3 tracking-tighter group-hover:text-primary transition-colors">
                                    {{ $routine->name }}</h3>
                                <div class="flex items-center gap-2 text-gray-500 text-sm mb-6">
                                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="font-medium truncate">{{ ucfirst($routine->goal) }}</span>
                                </div>
                                <a href="{{ route('routines.show', $routine) }}"
                                    class="flex items-center justify-center w-full py-4 bg-dark hover:bg-primary text-white font-bold rounded-2xl transition-all border border-gray-800 hover:border-primary group/btn overflow-hidden relative shadow-lg">
                                    <span class="relative z-10 flex items-center gap-2">
                                        Explorar Rutina
                                        <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-dynamic-component>