<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Wisata Interaktif')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-800">
<nav class="bg-teal-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4 flex-wrap">
        <a href="{{ route('beranda') }}" class="font-bold text-lg">Wisata Interaktif</a>
        <div class="flex-1"></div>
        @auth
            @if(auth()->user()->adalah('wisatawan'))
                <a href="{{ route('pemesanan.index') }}">Tiket Saya</a>
            @else
                <a href="{{ route('admin.dashboard') }}">Panel</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="underline">Keluar ({{ auth()->user()->nama }})</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a><a href="{{ route('daftar') }}">Daftar</a>
        @endauth
    </div>
</nav>
<main class="max-w-6xl mx-auto px-4 py-6">
    @if(session('sukses'))<div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4">{{ session('sukses') }}</div>@endif
    @if(session('galat'))<div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4">{{ session('galat') }}</div>@endif
    @if($errors->any())<div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('isi')
</main>
<footer class="text-center text-xs text-gray-500 py-6">Sistem Informasi Wisata Interaktif · Daftar kredit foto: <a class="underline" href="{{ asset('images/seed/KREDIT-FOTO.txt') }}">KREDIT-FOTO.txt</a></footer>
@stack('script')
</body>
</html>
