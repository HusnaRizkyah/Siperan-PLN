<div class="h-full flex flex-col bg-primary-blue text-white p-4">
    <div class="text-center py-4">
        <i class="bi bi-person-circle text-6xl"></i>
        {{-- Menampilkan Nama Pengguna --}}
        <h5 class="font-bold mt-2 mb-0">{{ Auth::user()->nama }}</h5>
        {{-- Menampilkan Jabatan Pengguna --}}
        <small class="text-white/70 capitalize">
            {{ Auth::user()->jabatan->nama_jabatan ?? 'Jabatan Tidak Ditemukan' }}
        </small>
    </div>

    <nav class="flex-1 space-y-2 mt-4 overflow-y-auto pr-2">

        {{-- Grup Menu: Manajemen Data --}}
        @role('Superadmin')
        <div>
            <span class="text-xs font-semibold uppercase text-white/50 px-3 pt-4 block">Manajemen Data</span> {{-- DIUBAH: pt-2 menjadi pt-4 untuk spacing lebih --}}
            <div x-data="{ open: {{ request()->routeIs('admin.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" 
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-people text-xl"></i>
                        <span class="font-bold">User</span> {{-- DIJAGA: font-bold untuk menu utama --}}
                    </span>
                    <i class="bi transition-transform duration-300" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                </button>
                <div x-show="open" x-transition class="pl-8 mt-1 relative">
                    {{-- DIUBAH: Style untuk item aktif --}}
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded {{ request()->routeIs('admin.users.*') ? 'bg-white' : 'bg-white/20' }}"></span>
                    <a href="{{ route('admin.users.index') }}" 
                       class="block p-2 rounded-md text-sm no-underline {{ request()->routeIs('admin.users.*') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}"> {{-- DIUBAH: hover effect --}}
                        Data User
                    </a>
                </div>
            </div>
        </div>
        @endrole

        {{-- Grup Menu: Usulan --}}
        @hasanyrole('Input Usulan|Monitoring Usulan ULP Sendiri|Monitoring Usulan Seluruh ULP')
        <div>
            <span class="text-xs font-semibold uppercase text-white/50 px-3 pt-4 block">Usulan</span> {{-- DIUBAH: pt-2 menjadi pt-4 --}}
            <div x-data="{ open: {{ request()->routeIs('usulan.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" 
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-lightbulb text-xl"></i>
                        <span class="font-bold">Usulan</span>
                    </span>
                    <i class="bi transition-transform duration-300" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                </button>
                <div x-show="open" x-transition class="pl-8 mt-1 relative">
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded {{ request()->routeIs('usulan.create') ? 'bg-white' : 'bg-white/20' }}"></span>
                    @hasanyrole('Input Usulan')
                    <a href="{{ route('usulan.create') }}" 
                    class="block p-2 rounded-md text-sm no-underline {{ request()->routeIs('usulan.create') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                        Input Usulan
                    </a>
                    @endhasanyrole
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded {{ request()->routeIs('usulan.index', 'usulan.show') ? 'bg-white' : 'bg-white/20' }}"></span>
                    @hasanyrole('Monitoring Usulan ULP Sendiri|Monitoring Usulan Seluruh ULP')
                    <a href="{{ route('usulan.index') }}" 
                       class="block p-2 rounded-md text-sm no-underline {{ request()->routeIs('usulan.index', 'usulan.show') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                        Monitoring Usulan
                    </a>
                    @endhasanyrole
                </div>

                @if(auth()->id() == 9)
                <div class="mt-4">
                <span class="text-xs font-semibold uppercase text-white/50 px-3 block mb-2">
                    PRIORITAS
                </span>
                <div x-data="{ openPrioritas: {{ request()->routeIs('prioritas.*') ? 'true' : 'false' }} }">
                    <button @click="openPrioritas = !openPrioritas"
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                        <span class="flex items-center gap-4">
                            <i class="bi bi-bar-chart-line text-xl"></i>
                            <span class="font-bold">
                                Prioritas
                            </span>
                        </span>
                        <i class="bi transition-transform duration-300"
                            :class="openPrioritas ? 'bi-chevron-down' : 'bi-chevron-right'">
                        </i>
                    </button>
                    <div x-show="openPrioritas" x-transition class="pl-8 mt-1 relative">
                        <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded bg-white/20"></span>
                        <a href="{{ route('prioritas.data-usulan') }}"
                        class="block p-2 rounded-md text-sm no-underline
                        {{ request()->routeIs('prioritas.data-usulan') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                            Data Usulan
                        </a>
                        <a href="{{ route('prioritas.data-kriteria') }}"
                        class="block p-2 rounded-md text-sm no-underline
                        {{ request()->routeIs('prioritas.data-kriteria') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                            Data Kriteria
                        </a>
                        <a href="{{ route('prioritas.penilaian-alternatif') }}"
                        class="block p-2 rounded-md text-sm no-underline
                        {{ request()->routeIs('prioritas.penilaian-alternatif') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                            Penilaian Alternatif
                        </a>
                        <a href="{{ route('prioritas.normalisasi') }}"
                        class="block p-2 rounded-md text-sm no-underline
                        {{ request()->routeIs('prioritas.normalisasi') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                            Normalisasi
                        </a>
                        <a href="{{ route('prioritas.hasil-prioritas') }}"
                        class="block p-2 rounded-md text-sm no-underline
                        {{ request()->routeIs('prioritas.hasil-prioritas') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10' }}">
                            Hasil Prioritas
                        </a>
                    </div>
                </div>
            </div>
            </div>
            @endif
        </div>
        @endhasanyrole

        @if(in_array(auth()->id(), [2,3,6,8,15]))
        <div class="mt-4">
            <span class="text-xs font-semibold uppercase text-white/50 px-3 block mb-2">
                PRIORITAS
            </span>
            <div x-data="{ openPrioritas: true }">
                <button @click="openPrioritas = !openPrioritas"
                    class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-bar-chart-line text-xl"></i>
                        <span class="font-bold">
                            Prioritas
                        </span>
                    </span>

                    <i class="bi transition-transform duration-300"
                        :class="openPrioritas ? 'bi-chevron-down' : 'bi-chevron-right'">
                    </i>
                </button>
                <div x-show="openPrioritas" x-transition class="pl-8 mt-1 relative">
                <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded{{ request()->routeIs('prioritas.*') ? 'bg-white' : 'bg-white/20' }}"></span>
                    <a href="{{ route('prioritas.hasil-prioritas') }}"
                        class="block p-2 rounded-md text-sm text-white/80 hover:bg-white/10 no-underline
                        {{ request()->routeIs('prioritas.hasil-prioritas') ? 'bg-accent-blue font-semibold text-white' : '' }}">
                        Hasil Prioritas
                    </a>
                </div>
            </div>
        </div>
        @endif
    </nav>
    
    <div class="pt-4"> 
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" onclick="confirmLogout(event)" 
                    class="w-full flex items-center gap-4 p-3 rounded-lg hover:bg-white/10 transition duration-200 text-left">
                <i class="bi bi-box-arrow-left text-xl"></i>
                <span class="font-bold">Logout</span>
            </button>
        </form>
    </div>
</div>