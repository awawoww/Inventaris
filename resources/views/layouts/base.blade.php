@php
    $appSettings = \App\Models\PengaturanSistem::current();
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $appSettings->nama_aplikasi)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class', 'bg-[#f8f8f2] text-[#5a4336] min-h-screen')">
    @if (session('success'))
        <div id="flash-toast" class="no-print fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-[10px] border border-[#d8dfca] bg-[#edf1e3] px-4 py-3 text-[13px] font-medium text-[#5e714a] shadow-sm">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-[#5a4336] hover:opacity-70">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div id="flash-toast" class="no-print fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-[10px] border border-[#e7cfc4] bg-[#f7e8e1] px-4 py-3 text-[13px] font-medium text-[#ae6254] shadow-sm">
            <span>! {{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-[#5a4336] hover:opacity-70">✕</button>
        </div>
    @endif

    @yield('content')

    <script>
        setTimeout(() => {
            const toast = document.getElementById('flash-toast');
            if (toast) {
                toast.style.transition = 'opacity 0.3s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }
        }, 4500);
    </script>
    @stack('scripts')
</body>
</html>
