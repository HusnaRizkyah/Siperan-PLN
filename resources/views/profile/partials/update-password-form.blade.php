<section x-data="{ isEditing: false }" class="bg-white shadow-sm sm:rounded-lg">
    <div class="p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-900">
                    Ubah Password
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
                </p>
            </div>
            <button @click="isEditing = !isEditing" 
                    x-text="isEditing ? 'Batal' : 'Ubah Password'" 
                    class="px-3 py-1 text-sm font-medium rounded-md border border-primary-blue text-primary-blue hover:bg-primary-blue hover:text-white transition">
            </button>
        </div>

        <div x-show="isEditing" style="display: none;" class="mt-6 border-t border-gray-200 pt-6">
            @if ($errors->updatePassword->any())
                <div class="mb-4">
                    <div class="font-medium text-red-600">Whoops! Something went wrong.</div>

                    <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @if (session('message'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('message') }}
                    </div>
                @endif
                @csrf
                @method('put')

                <div>
                    <x-input-label for="current_password" value="Password Saat Ini" />
                    <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Password Baru" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</section>