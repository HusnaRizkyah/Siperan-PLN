<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-black leading-tight">
            Buat User Baru
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
                        @csrf
                        {{-- Nama --}}
                        <div>
                            <x-input-label for="nama" value="Nama Lengkap" />
                            <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama')" required autofocus />
                        </div>
                        
                        {{-- NIP --}}
                        <div>
                            <x-input-label for="nip" value="NIP" />
                            <x-text-input id="nip" class="block mt-1 w-full" type="text" name="nip" :value="old('nip')" required />
                        </div>

                        {{-- Unit --}}
                        <div>
                            <x-input-label for="unit_id" value="Unit" />
                            <select name="unit_id" id="unit_id" class="block mt-1 w-full border-gray-300 focus:border-accent-blue focus:ring-accent-blue rounded-md shadow-sm">
                                <option value="">Pilih Unit</option>
                                @foreach($units as $id => $nama_unit)
                                    <option value="{{ $id }}">{{ $nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jabatan --}}
                        <div>
                            <x-input-label for="jabatan_id" value="Bidang / Jabatan" />
                            <select name="jabatan_id" id="jabatan_id" class="block mt-1 w-full border-gray-300 focus:border-accent-blue focus:ring-accent-blue rounded-md shadow-sm">
                                <option value="">Pilih Jabatan</option>
                                @foreach($jabatans as $id => $nama_jabatan)
                                    <option value="{{ $id }}">{{ $nama_jabatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Roles --}}
                        <div>
                            <x-input-label value="Roles" />
                            <div class="mt-2 space-y-2">
                                @foreach ($roles as $role)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}" class="rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                                        <span class="ms-2 text-sm text-gray-600">{{ $role }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                Simpan
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>