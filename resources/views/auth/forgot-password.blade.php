<x-guest-layout>
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-xl shadow-2xl">
        <div class="text-center mb-8">
            <img src="{{ asset('images/Logo.png') }}" alt="Logo PLN" class="w-48 mx-auto mb-5">
            <h1 class="text-3xl font-bold text-gray-800">Lupa Password</h1>
            <p class="text-gray-500 mt-2">Masukkan NIP Anda untuk meminta reset password kepada admin.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.request.submit') }}">
            @csrf

            <!-- NIP -->
            <div>
                <x-input-label for="nip" value="NIP" />
                <x-text-input id="nip" class="block mt-1 w-full" type="text" name="nip" :value="old('nip')" required autofocus placeholder="Masukkan NIP Anda"/>
                <x-input-error :messages="$errors->get('nip')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                    Kembali ke Login
                </a>

                <x-primary-button class="ms-4">
                    Kirim Permintaan Reset
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
