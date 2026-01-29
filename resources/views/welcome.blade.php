<x-guest-layout>
    <div class="relative bg-dark overflow-hidden">
        <!-- Hero Section -->
        <div class="relative pt-16 pb-32 flex content-center items-center justify-center min-h-screen-75">
            <div class="absolute top-0 w-full h-full bg-center bg-cover"
                style="background-image: url('{{ asset('storage/images/hero.png') }}');">
                <span class="w-full h-full absolute opacity-70 bg-black"></span>
            </div>

            <div class="container relative mx-auto">
                <div class="items-center flex flex-wrap">
                    <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                        <div class="pr-12">
                            <h1 class="text-white font-bold text-5xl md:text-7xl">
                                TRANSFORMA TU <span class="text-primary">CUERPO</span>
                            </h1>
                            <p class="mt-4 text-lg text-gray-300">
                                Únete al gimnasio más moderno de la ciudad. Equipamiento de última generación,
                                entrenadores expertos y el ambiente perfecto para superar tus límites.
                            </p>
                            <div class="mt-8 flex justify-center gap-4">
                                <a href="{{ route('routines.public') }}"
                                    class="bg-primary hover:bg-orange-600 text-white font-bold py-4 px-8 rounded-full shadow-lg shadow-orange-500/30 transform hover:-translate-y-1 transition-all">
                                    Ver Rutinas
                                </a>
                                <a href="{{ route('login') }}"
                                    class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-black font-bold py-4 px-8 rounded-full transition-all">
                                    Iniciar Sesión
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Public Routines Section -->
        <section class="py-24 bg-dark">
            <div class="container mx-auto px-4">
                <div class="flex flex-wrap justify-center text-center mb-12">
                    <div class="w-full lg:w-6/12 px-4">
                        <h2 class="text-4xl font-semibold text-white">Nuestras Rutinas</h2>
                        <p class="text-lg leading-relaxed m-4 text-gray-400">
                            Prueba algunas de nuestras rutinas más populares diseñadas para diferentes niveles y
                            objetivos.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($featuredRoutines as $routine)
                        <div
                            class="bg-surface rounded-2xl border border-gray-800 overflow-hidden hover:border-primary/50 transition-all group">
                            <div class="h-48 bg-gray-800 relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                                @if($routine->media_path && $routine->media_type === 'image')
                                    <img src="{{ Storage::url($routine->media_path) }}" alt="{{ $routine->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=800&auto=format&fit=crop"
                                        alt=""
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @endif
                                <div class="absolute bottom-4 left-4 z-20">
                                    <span
                                        class="px-2 py-1 bg-primary text-white text-[10px] font-bold rounded uppercase tracking-wider">
                                        {{ $routine->level }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-white mb-2">{{ $routine->name }}</h3>
                                <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                                    {{ ucfirst($routine->goal) }}
                                </p>
                                <a href="{{ route('routines.show', $routine) }}"
                                    class="inline-flex items-center text-primary font-semibold hover:text-white transition-colors">
                                    Ver Detalles
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-10">
                            <p class="text-gray-500 italic">No hay rutinas destacadas en este momento.</p>
                        </div>
                    @endforelse
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('routines.public') }}"
                        class="inline-flex items-center text-gray-400 hover:text-white transition-colors font-medium">
                        Ver todo el catálogo de rutinas
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="pb-20 bg-dark -mt-24">
            <div class="container mx-auto px-4">
                <div class="flex flex-wrap">
                    <div class="lg:pt-12 pt-6 w-full md:w-4/12 px-4 text-center">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-surface w-full mb-8 shadow-lg rounded-lg border border-gray-800 hover:border-primary/50 transition-all group">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-primary">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <h6 class="text-xl font-semibold text-white">Entrenamiento Intenso</h6>
                                <p class="mt-2 mb-4 text-gray-400">
                                    Rutinas diseñadas para maximizar tu rendimiento y resultados en tiempo récord.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-4/12 px-4 text-center">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-surface w-full mb-8 shadow-lg rounded-lg border border-gray-800 hover:border-primary/50 transition-all group mt-4 md:mt-0">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-primary">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h6 class="text-xl font-semibold text-white">Horarios Flexibles</h6>
                                <p class="mt-2 mb-4 text-gray-400">
                                    Accede a nuestras instalaciones o rutinas online en el momento que prefieras.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 w-full md:w-4/12 px-4 text-center">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-surface w-full mb-8 shadow-lg rounded-lg border border-gray-800 hover:border-primary/50 transition-all group">
                            <div class="px-4 py-5 flex-auto">
                                <div
                                    class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-primary">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h6 class="text-xl font-semibold text-white">Resultados Garantizados</h6>
                                <p class="mt-2 mb-4 text-gray-400">
                                    Sigue nuestros planes y verás el cambio. Tu compromiso es nuestra motivación.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-guest-layout>