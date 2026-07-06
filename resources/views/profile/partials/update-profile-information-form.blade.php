<section x-data="{ isEditing: false }" class="bg-white shadow-sm sm:rounded-lg">
    <div class="p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-900">
                    Informasi Profil
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Lihat atau perbarui data pribadi Anda.
                </p>
            </div>
            <button @click="isEditing = !isEditing" 
                    x-text="isEditing ? 'Batal' : 'Ubah Data'" 
                    class="px-3 py-1 text-sm font-medium rounded-md border border-primary-blue text-primary-blue hover:bg-primary-blue hover:text-white transition">
            </button>
        </div>

        <div class="mt-6 border-t border-gray-200 pt-6">
            <div x-show="!isEditing" class="space-y-4">
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-sm text-gray-500 col-span-1">Nama</div>
                    <div class="text-sm text-gray-900 col-span-2">{{ $user->nama }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-sm text-gray-500 col-span-1">NIP</div>
                    <div class="text-sm text-gray-900 col-span-2">{{ $user->nip }}</div>
                </div>

                 {{-- Tambahkan field lain jika ada, misal: no telepon --}}
            </div>

            <div x-show="isEditing" style="display: none;">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="nama" value="Nama" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $user->nama)" required autofocus autocomplete="nama" />
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    </div>

                    <div>
                        <x-input-label for="nip" value="NIP" />
                        <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full" :value="old('nip', $user->nip)" required autocomplete="nip" />
                        <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                    </div>
                    {{-- Tambahkan input field lain jika ada --}}
                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>