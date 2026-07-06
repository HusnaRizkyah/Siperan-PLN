<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </x-slot>

    <div class="py-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-5 text-center">
                    <h1 class="display-1 fw-bold text-danger">403</h1>
                    <h2 class="fw-bold mb-4">Akses Ditolak</h2>
                    <p class="lead text-muted mb-4">
                        {{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.' }}
                    </p>
                    <a href="{{ url()->previous() }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Sebelumnya
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
