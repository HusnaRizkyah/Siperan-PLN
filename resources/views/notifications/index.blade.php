<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifikasi Anda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Notifikasi</h3>
                        @if (!$notifications->isEmpty())
                            <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                                @csrf
                                <x-primary-button>
                                    {{ __('Tandai Semua Sudah Dibaca') }}
                                </x-primary-button>
                            </form>
                        @endif
                    </div>

                    @if ($notifications->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500">Tidak ada notifikasi untuk ditampilkan.</p>
                            <p class="text-gray-400 text-sm mt-2">Semua notifikasi Anda sudah dibaca atau belum ada notifikasi baru.</p>
                        </div>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach ($notifications as $notification)
                                <li class="py-4 px-2 rounded-lg transition-all duration-200 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50 hover:bg-blue-100' }}">
                                    <div class="flex items-start space-x-4">
                                        <div class="flex-shrink-0 mt-1">
                                            <i class="bi {{ $notification->data['icon'] ?? 'bi-info-circle' }} {{ $notification->data['icon_color'] ?? 'text-primary' }} text-2xl"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold {{ $notification->read_at ? 'text-gray-600' : 'text-gray-900' }}">
                                                {{ $notification->data['title'] ?? 'Judul Notifikasi' }}
                                            </p>
                                            <p class="text-sm {{ $notification->read_at ? 'text-gray-500' : 'text-gray-700' }} mt-1">
                                                {{ $notification->data['message'] ?? 'Pesan Notifikasi' }}
                                            </p>
                                            <div class="flex items-center text-xs text-gray-400 mt-2">
                                                <span class="mr-2">{{ $notification->created_at->diffForHumans() }}</span>
                                                @if ($notification->data['url'] ?? false)
                                                    <a href="{{ $notification->data['url'] }}" class="text-blue-600 hover:underline flex items-center">
                                                        Lihat Detail
                                                        <i class="bi bi-box-arrow-up-right ml-1 text-xs"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 flex flex-col items-end space-y-2">
                                            @if (!$notification->read_at)
                                                <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}">
                                                    @csrf
                                                    <x-secondary-button class="text-xs py-1 px-2">
                                                        {{ __('Tandai Sudah Dibaca') }}
                                                    </x-secondary-button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-500">Sudah Dibaca</span>
                                            @endif
                                            <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button class="text-xs py-1 px-2">
                                                    {{ __('Hapus') }}
                                                </x-danger-button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>