<section class="bg-white shadow-sm sm:rounded-lg">
    <div class="p-6">
        <header>
            <h2 class="text-lg font-medium text-red-700">
                Hapus Akun
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.
            </p>
        </header>

        <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="mt-6">
            Hapus Akun Saya
        </x-danger-button>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            {{-- Isi modal dari backend tidak perlu diubah, karena sudah fungsional --}}
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')
                <h2 class="text-lg font-medium text-gray-900">
                    Apakah Anda yakin ingin menghapus akun Anda?
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Masukkan password Anda untuk mengonfirmasi penghapusan akun secara permanen.
                </p>
                <div class="mt-6">
                    <x-input-label for="password" value="Password" class="sr-only" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-3/4" placeholder="Password" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>
                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        Batal
                    </x-secondary-button>
                    <x-danger-button class="ms-3">
                        Hapus Akun
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    </div>
</section>