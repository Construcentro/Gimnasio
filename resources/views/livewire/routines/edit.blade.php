<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.routines.index') }}" class="text-gray-500 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <h2 class="text-3xl font-bold text-white">Editar Rutina: {{ $routine->name }}</h2>
    </div>

    <div class="bg-surface p-8 rounded-xl border border-gray-800 shadow-xl space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Nombre de la Rutina</label>
                <input wire:model="name" type="text"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Objetivo</label>
                <input wire:model="goal" type="text" placeholder="Ej: Pérdida de Peso, Hipertrofia..."
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                @error('goal')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Nivel</label>
                <select wire:model="level"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                    <option value="beginner">Principiante</option>
                    <option value="intermediate">Intermedio</option>
                    <option value="advanced">Avanzado</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Duración Estimada</label>
                <input wire:model="duration" type="text" placeholder="Ej: 45-60 min"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none">
                @error('duration')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center space-x-3 pt-8">
                <input wire:model="is_featured" type="checkbox"
                    class="w-5 h-5 rounded border-gray-700 bg-dark text-primary focus:ring-primary">
                <label class="text-white">Destacar esta rutina</label>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Imagen o Video Demostrativo</label>

                @if ($currentMedia && !$media)
                    <div class="mb-4 relative group w-64 h-36 rounded-lg overflow-hidden border border-gray-700">
                        @if ($routine->media_type === 'video')
                            <video class="w-full h-full object-cover">
                                <source src="{{ Storage::url($currentMedia) }}" type="video/mp4">
                            </video>
                        @else
                            <img src="{{ Storage::url($currentMedia) }}" class="w-full h-full object-cover">
                        @endif
                        <div
                            class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-white text-xs font-bold">Media Actual</span>
                        </div>
                    </div>
                @endif

                <div class="flex items-center justify-center w-full">
                    <label
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-700 border-dashed rounded-lg cursor-pointer bg-dark/30 hover:bg-dark/50 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            @if ($media)
                                <div class="flex flex-col items-center">
                                    @if (str_starts_with($media->getMimeType(), 'image/'))
                                        <img src="{{ $media->temporaryUrl() }}" class="w-32 h-32 object-cover rounded-lg mb-2">
                                    @elseif (str_starts_with($media->getMimeType(), 'video/'))
                                        <div class="flex items-center text-primary mb-2">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="text-primary font-bold text-xs text-center">
                                        {{ $media->getClientOriginalName() }}
                                    </div>
                                </div>
                            @else
                                <svg class="w-8 h-8 mb-4 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Haz clic para
                                        cambiar</span>
                                    o arrastra y suelta</p>
                                <p class="text-xs text-gray-500">PNG, JPG, MP4 (MAX. 20MB)</p>
                            @endif
                        </div>
                        <input wire:model="media" type="file" class="hidden" />
                    </label>
                </div>
                @error('media')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Instrucciones de Realización</label>
                <textarea wire:model="instructions" rows="4"
                    placeholder="Describe los pasos para realizar esta rutina correctamente..."
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none"></textarea>
                @error('instructions')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="border-t border-gray-800 pt-6">
            <h3 class="text-xl font-bold text-white mb-4">Ejercicios</h3>

            <div class="space-y-4">
                @foreach ($exercises as $index => $exercise)
                    <div class="flex items-start gap-4 bg-dark/50 p-4 rounded-lg border border-gray-700">
                        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input wire:model="exercises.{{ $index }}.name" type="text" placeholder="Nombre Ejercicio"
                                class="bg-surface border border-gray-700 text-white rounded px-3 py-2 text-sm focus:border-primary outline-none">
                            <input wire:model="exercises.{{ $index }}.sets" type="text" placeholder="Series (Ej: 4)"
                                class="bg-surface border border-gray-700 text-white rounded px-3 py-2 text-sm focus:border-primary outline-none">
                            <input wire:model="exercises.{{ $index }}.reps" type="text" placeholder="Repeticiones (Ej: 12)"
                                class="bg-surface border border-gray-700 text-white rounded px-3 py-2 text-sm focus:border-primary outline-none">
                        </div>
                        <button wire:click="removeExercise({{ $index }})" class="text-gray-500 hover:text-red-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>

            <button wire:click="addExercise"
                class="mt-4 text-primary hover:text-orange-400 text-sm font-semibold flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Agregar Ejercicio
            </button>
        </div>

        <div class="pt-6 border-t border-gray-800 text-right">
            <button wire:click="save"
                class="bg-primary hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg shadow-orange-500/20 transform hover:-translate-y-0.5 transition-all">
                Actualizar Rutina
            </button>
        </div>
    </div>
</div>