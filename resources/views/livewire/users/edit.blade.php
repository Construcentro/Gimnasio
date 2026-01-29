<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-white">Editar Usuario</h2>
        @php
            $isRestricted = auth()->user()->role === 'admin' || auth()->user()->role === 'instructor';
        @endphp
        @if(!$isRestricted)
            <a href="{{ route('admin.users.show', $user) }}"
                class="text-gray-400 hover:text-white transition-colors flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Volver
            </a>
        @else
            <a href="{{ route('admin.users.index') }}"
                class="text-gray-400 hover:text-white transition-colors flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Volver
            </a>
        @endif
    </div>

    <form wire:submit="save" class="bg-surface p-8 rounded-xl border border-gray-800 shadow-xl space-y-6">
        @if($isRestricted)
            <div class="bg-blue-500/10 border border-blue-500/20 p-4 rounded-lg mb-6 flex items-center gap-3">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-blue-200">Como
                    {{ auth()->user()->role === 'admin' ? 'administrador' : 'instructor' }}, solo puedes actualizar los
                    datos físicos y el rol del usuario.
                </p>
            </div>
        @endif

        <!-- Basic Info -->
        <h3 class="text-xl font-semibold text-primary border-b border-gray-800 pb-2">Información Básica</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Nombre Completo</label>
                <input wire:model="name" type="text" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Email</label>
                <input wire:model="email" type="email" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Documento / DNI</label>
                <input wire:model="document" type="text" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('document') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Teléfono</label>
                <input wire:model="phone" type="text" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            @if(!$isRestricted)
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">Nueva Contraseña (dejar vacío para no
                        cambiar)</label>
                    <input wire:model="password" type="password"
                        class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Rol</label>
                <select wire:model="role"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
                    <option value="user">Usuario</option>
                    <option value="instructor">Instructor</option>
                    <option value="admin">Administrador</option>
                </select>
                @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Estado</label>
                <select wire:model="status" {{ $isRestricted ? 'disabled' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                    <option value="active">Activo</option>
                    <option value="inactive">Inactivo</option>
                    <option value="overdue">Vencido</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Physical Info -->
        <h3 class="text-xl font-semibold text-primary border-b border-gray-800 pb-2 pt-4">Información Física</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Peso (kg)</label>
                <input wire:model="weight" type="number" step="0.01"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
                @error('weight') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Estatura (cm)</label>
                <input wire:model="height" type="number" step="0.01"
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
                @error('height') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Género</label>
                <select wire:model="gender" {{ $isRestricted ? 'disabled' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                    <option value="">Seleccionar...</option>
                    <option value="male">Masculino</option>
                    <option value="female">Femenino</option>
                    <option value="other">Otro</option>
                </select>
                @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Fecha de Nacimiento</label>
                <input wire:model="birth_date" type="date" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('birth_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Emergency & Medical -->
        <h3 class="text-xl font-semibold text-primary border-b border-gray-800 pb-2 pt-4">Emergencia y Salud</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Contacto de Emergencia</label>
                <input wire:model="emergency_contact" type="text" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('emergency_contact') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="{{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Tel. Emergencia</label>
                <input wire:model="emergency_phone" type="text" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}">
                @error('emergency_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 {{ $isRestricted ? 'opacity-60' : '' }}">
                <label class="block text-sm font-medium text-gray-400 mb-1">Condiciones Médicas</label>
                <textarea wire:model="medical_conditions" rows="3" {{ $isRestricted ? 'readonly' : '' }}
                    class="w-full bg-dark border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none {{ $isRestricted ? 'cursor-not-allowed' : '' }}"></textarea>
                @error('medical_conditions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end gap-4 pt-4">
            <a href="{{ route('admin.users.index') }}"
                class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-lg transition-all">
                Cancelar
            </a>
            <button type="submit"
                class="bg-primary hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg shadow-orange-500/20 transition-all flex items-center">
                <span wire:loading.remove>Actualizar Usuario</span>
                <span wire:loading class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Procesando...
                </span>
            </button>
        </div>
    </form>
</div>