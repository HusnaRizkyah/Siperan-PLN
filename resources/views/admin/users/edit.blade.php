<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
            Edit User: {{ $user->nama }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama, NIP, Unit, Jabatan, Roles (sama seperti form create, tapi dengan value) --}}
                        <div>
                            <x-input-label for="nama" value="Nama Lengkap" />
                            <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama', $user->nama)" required autofocus />
                        </div>
                        
                        <div>
                            <x-input-label for="nip" value="NIP" />
                            <x-text-input id="nip" class="block mt-1 w-full" type="text" name="nip" :value="old('nip', $user->nip)" required />
                        </div>

                        <div>
                            <x-input-label for="unit_id" value="Unit" />
                            <select name="unit_id" id="unit_id" class="block mt-1 w-full border-gray-300 focus:border-accent-blue focus:ring-accent-blue rounded-md shadow-sm">
                                @foreach($units as $id => $nama_unit)
                                    <option value="{{ $id }}" @if($user->unit_id == $id) selected @endif>{{ $nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="jabatan_id" value="Bidang / Jabatan" />
                            <select name="jabatan_id" id="jabatan_id" class="block mt-1 w-full border-gray-300 focus:border-accent-blue focus:ring-accent-blue rounded-md shadow-sm">
                                @foreach($jabatans as $id => $nama_jabatan)
                                    <option value="{{ $id }}" @if($user->jabatan_id == $id) selected @endif>{{ $nama_jabatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label value="Roles" />
                            <div class="mt-2 space-y-2">
                                @foreach ($roles as $role)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}" class="rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue" @if(in_array($role, $userRoles)) checked @endif>
                                        <span class="ms-2 text-sm text-gray-600">{{ $role }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- Reset Password Section --}}
                        <div>
                            <h3 class="font-semibold text-lg">Reset Password</h3>
                            <p class="text-sm text-gray-600">Kosongkan jika tidak ingin mengubah password.</p>
                        </div>

                        <div>
                            <x-input-label for="password" value="Password Baru" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                Simpan Perubahan
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>