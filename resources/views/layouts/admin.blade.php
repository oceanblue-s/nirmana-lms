<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengelola — Nirmana Creative Academy')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { navy: '#071D40', brandblue: '#07539A', teal: '#009E9C', offwhite: '#F7F9FA' },
                    fontFamily: { heading: ['Poppins', 'sans-serif'], sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F7F9FA; }
        h1, h2, h3, h4, .font-heading { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex bg-offwhite text-slate-800">

    {{-- Sidebar --}}
    <aside class="w-64 shrink-0 bg-navy text-slate-200 hidden lg:flex flex-col border-r border-white/10">
        <div class="h-16 flex items-center px-5 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}">
                <x-brand-logo :dark="true" size="sm" />
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <p class="text-[10px] uppercase tracking-widest text-slate-400 px-3 mb-2 font-semibold">Operasional</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.programs') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.programs') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Program &amp; Jadwal</span>
            </a>
            <a href="{{ route('admin.payments') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.payments') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Pembayaran &amp; Invoice</span>
            </a>
            <a href="{{ route('admin.certificates') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.certificates') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Persetujuan Sertifikat</span>
            </a>
            <a href="{{ route('admin.leads') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.leads') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Leads IHT &amp; Corporate</span>
            </a>
            <a href="{{ route('admin.checkin') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.checkin') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Check-in Tiket QR</span>
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.users') ? 'bg-teal text-white font-semibold' : 'hover:bg-white/10' }}">
                <span>Pengguna &amp; Peran</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" class="block text-center text-xs py-2 rounded-lg bg-white/10 hover:bg-white/15 transition">← Lihat Website Publik</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-xs py-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/5 transition">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <h1 class="font-heading font-semibold text-lg text-navy">@yield('header', 'Dashboard Admin')</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-navy">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-teal font-medium uppercase tracking-wide">
                        {{ auth()->user()->roles->pluck('label')->join(', ') ?: 'Staff' }}
                    </div>
                </div>
                <div class="w-9 h-9 rounded-full bg-navy text-white flex items-center justify-center text-xs font-bold">
                    {{ auth()->user()->initials() }}
                </div>
            </div>
        </header>

        {{-- Mobile quick nav --}}
        <div class="lg:hidden bg-navy text-white px-3 py-2 flex gap-2 overflow-x-auto text-xs">
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-teal' : 'bg-white/10' }}">Dashboard</a>
            <a href="{{ route('admin.programs') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.programs') ? 'bg-teal' : 'bg-white/10' }}">Program</a>
            <a href="{{ route('admin.payments') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.payments') ? 'bg-teal' : 'bg-white/10' }}">Pembayaran</a>
            <a href="{{ route('admin.certificates') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.certificates') ? 'bg-teal' : 'bg-white/10' }}">Sertifikat</a>
            <a href="{{ route('admin.leads') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.leads') ? 'bg-teal' : 'bg-white/10' }}">IHT/B2B</a>
            <a href="{{ route('admin.checkin') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap {{ request()->routeIs('admin.checkin') ? 'bg-teal' : 'bg-white/10' }}">Check-in</a>
        </div>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-medium">{{ session('error') }}</div>
            @endif
            @if(session('warning'))
                <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm font-medium">{{ session('warning') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
