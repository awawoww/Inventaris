@php
    $appSettings = \App\Models\PengaturanSistem::current();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $appSettings->nama_aplikasi)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class', 'bg-[#faf8f2] text-[#3e332a] min-h-screen')">
    @if (session('success'))
        <div id="flash-toast" class="no-print fixed bottom-5 right-5 z-50 flex max-w-sm items-start gap-3 rounded-xl border border-[#d7e2cf] bg-[#f0f6eb] px-4 py-3 text-[13px] text-[#4f6a4f] shadow-[0_8px_24px_rgba(62,51,42,0.08)]">
            <span class="mt-0.5 inline-block size-1.5 shrink-0 rounded-full bg-[#6e8a64]"></span>
            <span class="flex-1 leading-relaxed">{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="shrink-0 text-[#6b655f] hover:text-[#3e332a]" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div id="flash-toast" class="no-print fixed bottom-5 right-5 z-50 flex max-w-sm items-start gap-3 rounded-xl border border-[#ecd7d2] bg-[#fbf1ee] px-4 py-3 text-[13px] text-[#a65446] shadow-[0_8px_24px_rgba(62,51,42,0.08)]">
            <span class="mt-0.5 inline-block size-1.5 shrink-0 rounded-full bg-[#c96e5a]"></span>
            <span class="flex-1 leading-relaxed">{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="shrink-0 text-[#6b655f] hover:text-[#3e332a]" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @yield('content')

    <script>
        setTimeout(() => {
            const toast = document.getElementById('flash-toast');
            if (toast) {
                toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(6px)';
                setTimeout(() => toast.remove(), 260);
            }
        }, 4200);
    </script>
    @stack('scripts')
</body>
</html>
