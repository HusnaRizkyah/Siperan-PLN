<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPERAN PLN</title>
    <meta name="description" content="Halaman Login Sistem SIPERAN PLN UP3 Ogan Ilir">

    <link rel="icon" href="{{ asset('images/Icon.png') }}">

    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased overflow-hidden">
    {{-- PERUBAHAN UTAMA: Background dan overlay kini ada di container utama --}}
    <div class="relative h-screen flex bg-cover bg-center"
     style="background-image: url('{{ asset('images/background.jpg') }}');">
        {{-- Gradient Overlay untuk keseluruhan halaman --}}
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-sky-800 to-cyan-600 opacity-80"></div>

        {{-- BAGIAN KIRI: BRANDING (Sekarang hanya menampung teks, background dari parent) --}}
        <div class="relative hidden lg:flex w-1/2 items-center justify-center">
            <div class="text-white text-center p-12">
                <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="w-64 h-auto mx-auto mb-6">
                <h1 class="text-4xl font-bold leading-tight mb-4">Menerangi dan Menggerakkan Negeri</h1>
                <p class="text-lg text-blue-100">Sistem Usulan dan Perencanaan UP3 Ogan Ilir</p>
            </div>
        </div>
        
        <div class="relative w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
            {{-- Slot ini akan diisi oleh login.blade.php yang sudah kita jadikan kartu --}}
            {{ $slot }}
        </div>
    </div>
</body>
</html>