<x-guest-layout>
    {{-- PERUBAHAN UTAMA: Wrapper ini yang menjadi "kartu" melayang --}}
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-xl shadow-2xl">

        {{-- Header Form --}}
        <div class="text-center mb-8">
            <img src="{{ asset('images/Logo.png') }}" alt="Logo PLN" class="w-48 mx-auto mb-5">
            <h1 class="text-3xl font-bold text-gray-800">Selamat Datang</h1>
            <p class="text-gray-500 mt-2">Silakan masuk untuk melanjutkan.</p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        {{-- Form dengan Alpine.js untuk Password Toggle --}}
        <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
            @csrf
            <div class="space-y-6">
                {{-- Input NIP, Password, etc. --}}
                <div>
                    <label for="nip" class="block font-medium text-sm text-gray-700 mb-1">NIP</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="bi bi-person text-gray-400"></i></div>
                        <x-text-input id="nip" name="nip" type="text" :value="old('nip')" class="block w-full pl-10" required autofocus placeholder="Masukkan NIP Anda" />
                    </div>
                    <x-input-error :messages="$errors->get('nip')" class="mt-2" />
                </div>
                <div>
                    <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="bi bi-lock text-gray-400"></i></div>
                        <x-text-input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" class="block w-full pl-10" required placeholder="Masukkan password" />
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <button type="button" @click="showPassword = !showPassword" class="text-gray-500 hover:text-gray-700">
                                <i class="bi" x-bind:class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                            </button>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('password.request') }}">{{ __('Lupa password?') }}</a>
                    @endif
                </div>
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">{{ __('Log In') }}</button>
                </div>
            </div>
        </form>
    </div> 
</x-guest-layout>