<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPERAN PLN | Selamat Datang</title>
    <link rel="icon" href="{{ asset('images/Icon.png') }}">

    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Menambahkan text-shadow untuk keterbacaan yang lebih baik */
        .text-shadow {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
        }
        /* Menambahkan delay animasi untuk kemunculan bertahap */
        .animation-delay-300 { animation-delay: 300ms; }
        .animation-delay-500 { animation-delay: 500ms; }
        .animation-delay-700 { animation-delay: 700ms; }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="relative h-screen w-screen overflow-hidden">
        
        {{-- 1. Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/background.jpg') }}" alt="Power Plant Background" class="w-full h-full object-cover">
        </div>

        {{-- 2. Gradient Overlay --}}
        <div class="absolute inset-0 z-10 bg-gradient-to-b from-blue-900/70 via-sky-800/80 to-cyan-700/90"></div>

        {{-- 3. Konten Utama (Terintegrasi & di Tengah) --}}
        <div class="relative z-20 h-full flex flex-col items-center justify-center text-center text-white p-6">
            
            {{-- Logo --}}
            <img src="{{ asset('images/logo.png') }}" alt="PLN Logo" 
                 class="w-64 h-auto mb-6 p-2 bg-white rounded animate-fade-in-down">

            {{-- Judul Utama --}}
            <h1 class="text-4xl md:text-5xl font-bold text-shadow animate-fade-in-up animation-delay-300">
                Selamat Datang, Pegawai PLN!
            </h1>

            {{-- Sub-judul --}}
            <p class="mt-4 text-lg md:text-xl text-blue-100 max-w-2xl text-shadow animate-fade-in-up animation-delay-500">
                Silakan masuk untuk mengakses sistem SIPERAN.
            </p>

            {{-- Tombol Aksi --}}
            <div class="mt-10 animate-fade-in-up animation-delay-700">
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center px-10 py-3 bg-white border border-transparent rounded-full font-semibold text-base text-blue-800 uppercase tracking-widest hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 focus:ring-offset-blue-800 transition ease-in-out duration-150 transform hover:scale-105">
                    Masuk
                </a>
            </div>
        </div>
    </div>
</body>
</html>