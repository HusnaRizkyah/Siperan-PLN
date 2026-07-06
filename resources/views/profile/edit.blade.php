<x-app-layout>
    {{-- Menggunakan slot header untuk judul halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Saya
        </h2>
    </x-slot>

    {{-- Menggunakan grid untuk layout dua kolom, menjadi 1 kolom di layar kecil --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-1">
                <div class="bg-white shadow-sm sm:rounded-lg text-center p-6">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0078AA&color=fff&size=128" 
                         alt="Foto Profil" class="rounded-full mb-4 mx-auto">
                    <h3 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                {{-- Form Informasi Profil akan dimuat di sini --}}
                @include('profile.partials.update-profile-information-form')

                {{-- Form Ubah Password akan dimuat di sini --}}
                @include('profile.partials.update-password-form')
                
                {{-- Form Hapus Akun akan dimuat di sini --}}
                @include('profile.partials.delete-user-form')
            </div>
            
        </div>
    </div>

    @if (session('status'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="fixed top-5 right-5 z-50">
        <div class="{{ session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'bg-green-500' : 'bg-red-500' }} text-white font-bold rounded-t px-4 py-2">
            {{ session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'Success' : 'Error' }}
        </div>
        <div class="border border-t-0 {{ session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'border-green-400 bg-green-100' : 'border-red-400 bg-red-100' }} rounded-b px-4 py-3 {{ session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'text-green-700' : 'text-red-700' }}">
            <p>{{ session('message') }}</p>
        </div>
    </div>
    @endif
</x-app-layout>