@php
    $isAdmin = auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'instructor');
    $backRoute = $isAdmin ? route('admin.routines.index') : route('routines.public');
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="space-y-10">
        <!-- Breadcrumbs / Top Actions -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center space-x-6">
                <a href="{{ $backRoute }}"
                    class="group flex items-center justify-center w-12 h-12 bg-surface hover:bg-primary rounded-2xl transition-all shadow-xl hover:shadow-primary/20 border border-gray-800 hover:border-primary">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-white transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18">
                        </path>
                    </svg>
                </a>
                <div>
                    <nav class="flex text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-1">
                        <span class="hover:text-primary transition-colors">Rutinas</span>
                        <span class="mx-2">/</span>
                        <span class="text-gray-300">{{ $routine->level }}</span>
                    </nav>
                    <h2 class="text-3xl md:text-4xl font-black text-white tracking-tighter">{{ $routine->name }}</h2>
                </div>
            </div>

            @if ($isAdmin)
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.routines.edit', $routine) }}"
                        class="w-full md:w-auto px-6 py-3 rounded-xl font-bold transition-all bg-primary text-white shadow-lg shadow-primary/20 hover:bg-orange-600 hover:-translate-y-0.5 transform flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Editar Rutina
                    </a>
                </div>
            @endif
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Feature Highlights -->
            <div class="lg:col-span-12">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-surface p-4 rounded-2xl border border-gray-800 flex items-center gap-4">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Nivel</p>
                            <p class="text-sm font-bold text-white">{{ ucfirst($routine->level) }}</p>
                        </div>
                    </div>
                    <div class="bg-surface p-4 rounded-2xl border border-gray-800 flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Objetivo</p>
                            <p class="text-sm font-bold text-white">{{ $routine->goal }}</p>
                        </div>
                    </div>
                    <div class="bg-surface p-4 rounded-2xl border border-gray-800 flex items-center gap-4">
                        <div
                            class="w-10 h-10 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Duración Est.</p>
                            <p class="text-sm font-bold text-white">{{ $routine->duration ?? '45-60 min' }}</p>
                        </div>
                    </div>
                    <div class="bg-surface p-4 rounded-2xl border border-gray-800 flex items-center gap-4">
                        <div
                            class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center text-emerald-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Ejercicios</p>
                            <p class="text-sm font-bold text-white">{{ count($routine->content ?: []) }} Total</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Left Column: Media & Instructions -->
            <div class="lg:col-span-12">
                <div class="bg-surface rounded-3xl border border-gray-800 overflow-hidden shadow-2xl relative group">
                    @if ($routine->media_path)
                        <div class="aspect-video w-full bg-black flex items-center justify-center">
                            @if ($routine->media_type === 'video')
                                <video controls class="w-full h-full object-contain">
                                    <source src="{{ Storage::url($routine->media_path) }}" type="video/mp4">
                                    Tu navegador no soporta videos.
                                </video>
                            @else
                                <img src="{{ Storage::url($routine->media_path) }}" alt="{{ $routine->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                        </div>
                    @else
                        <div
                            class="aspect-video w-full bg-gradient-to-br from-gray-900 to-surface flex flex-col items-center justify-center text-gray-700">
                            <svg class="w-20 h-20 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="font-bold tracking-widest uppercase text-xs">Sin vista previa disponible</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Details Column -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-surface p-8 rounded-3xl border border-gray-800 shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                            <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                            Guía de Ejecución
                        </h3>
                        <div class="text-gray-400 text-sm leading-relaxed whitespace-pre-line italic">
                            "{{ $routine->instructions ?? 'Sigue el orden de los ejercicios para obtener mejores resultados. Mantén una hidratación constante.' }}"
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exercises Column -->
            <div class="lg:col-span-8">
                <div class="bg-surface rounded-3xl border border-gray-800 shadow-xl overflow-hidden">
                    <div class="p-8 border-b border-gray-800 flex justify-between items-center">
                        <h3 class="text-xl font-bold text-white flex items-center gap-3">
                            <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                            Cronograma de Entrenamiento
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr
                                    class="bg-gray-800/30 text-gray-500 uppercase text-[10px] font-black tracking-widest border-b border-gray-800">
                                    <th class="px-8 py-5">Movimiento</th>
                                    <th class="px-8 py-5">Volumen</th>
                                    <th class="px-8 py-5 text-right">Esfuerzo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800/50">
                                @php $content = $routine->content ?: []; @endphp
                                @forelse ($content as $exercise)
                                    <tr class="hover:bg-primary/[0.02] transition-colors group">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div
                                                    class="w-2 h-2 rounded-full bg-primary opacity-0 group-hover:opacity-100 transition-opacity">
                                                </div>
                                                <span
                                                    class="text-white font-bold group-hover:text-primary transition-colors">{{ $exercise['name'] }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="text-2xl font-black text-gray-300">{{ $exercise['sets'] }}</span>
                                                <span class="text-[10px] font-bold text-gray-600 uppercase">Sets</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <div
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-dark rounded-xl border border-gray-800 shadow-inner">
                                                <span class="text-xs font-black text-white">{{ $exercise['reps'] }}</span>
                                                <span
                                                    class="text-[8px] font-bold text-gray-500 uppercase tracking-tighter">Reps</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-8 py-20 text-center">
                                            <div class="flex flex-col items-center gap-2">
                                                <div
                                                    class="w-12 h-12 bg-gray-900 rounded-full flex items-center justify-center text-gray-700">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm font-bold text-gray-600 uppercase tracking-widest">Rutina
                                                    Vacía</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>< / d i v >  
 