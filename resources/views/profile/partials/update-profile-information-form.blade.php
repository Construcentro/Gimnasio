<section>
    <header>
        <h2 class="text-lg font-medium text-white">
            Información del Perfil
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            Actualiza la información de tu cuenta y dirección de correo electrónico.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)"
                required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="document" :value="__('Document / ID')" />
                <x-text-input id="document" name="document" type="text" class="mt-1 block w-full"
                    :value="old('document', $user->document)" />
                <x-input-error class="mt-2" :messages="$errors->get('document')" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone')" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <x-input-label for="weight" :value="__('Weight (kg)')" />
                <x-text-input id="weight" name="weight" type="number" step="0.01" class="mt-1 block w-full"
                    :value="old('weight', $user->weight)" />
                <x-input-error class="mt-2" :messages="$errors->get('weight')" />
            </div>

            <div>
                <x-input-label for="height" :value="__('Height (m/cm)')" />
                <x-text-input id="height" name="height" type="number" step="0.01" class="mt-1 block w-full"
                    :value="old('height', $user->height)" />
                <x-input-error class="mt-2" :messages="$errors->get('height')" />
            </div>

            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                <select id="gender" name="gender"
                    class="mt-1 block w-full bg-dark/50 border-gray-800 focus:border-primary focus:ring-primary rounded-xl shadow-sm text-gray-200 transition-all">
                    <option value="" class="bg-surface text-gray-400">{{ __('Select Gender') }}</option>
                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}
                        class="bg-surface text-gray-200">{{ __('Male') }}
                    </option>
                    <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}
                        class="bg-surface text-gray-200">
                        {{ __('Female') }}
                    </option>
                    <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}
                        class="bg-surface text-gray-200">
                        {{ __('Other') }}
                    </option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
            </div>

            <div>
                <x-input-label for="birth_date" :value="__('Birth Date')" />
                <x-text-input id="birth_date" name="birth_date" type="date" class="mt-1 block w-full"
                    :value="old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '')" />
                <x-input-error class="mt-2" :messages="$errors->get('birth_date')" />
            </div>

            <div>
                <x-input-label for="emergency_contact" :value="__('Emergency Contact Name')" />
                <x-text-input id="emergency_contact" name="emergency_contact" type="text" class="mt-1 block w-full"
                    :value="old('emergency_contact', $user->emergency_contact)" />
                <x-input-error class="mt-2" :messages="$errors->get('emergency_contact')" />
            </div>

            <div>
                <x-input-label for="emergency_phone" :value="__('Emergency Contact Phone')" />
                <x-text-input id="emergency_phone" name="emergency_phone" type="text" class="mt-1 block w-full"
                    :value="old('emergency_phone', $user->emergency_phone)" />
                <x-input-error class="mt-2" :messages="$errors->get('emergency_phone')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="medical_conditions" :value="__('Medical Conditions')" />
                <textarea id="medical_conditions" name="medical_conditions"
                    class="mt-1 block w-full bg-dark/50 border-gray-800 focus:border-primary focus:ring-primary rounded-xl shadow-sm text-gray-200 placeholder-gray-500 transition-all"
                    rows="3">{{ old('medical_conditions', $user->medical_conditions) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('medical_conditions')" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>