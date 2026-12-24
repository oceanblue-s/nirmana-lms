<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nirmana Creative Academy — LMS & Corporate Training Platform')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#071D40',
                        brandblue: '#07539A',
                        teal: '#009E9C',
                        offwhite: '#F7F9FA',
                    },
                    fontFamily: {
                        heading: ['Poppins', 'sans-serif'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F7F9FA; color: #0f172a; }
        h1, h2, h3, h4, h5, .font-heading { font-family: 'Poppins', sans-serif; }
        @media print { .no-print { display: none !important; } body { background: white !important; } }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-offwhite text-slate-800 antialiased">

    {{-- Top Navigation --}}
    <header class="no-print sticky top-0 z-40 bg-navy text-white border-b border-white/10 shadow-sm" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center">
                    <x-brand-logo :dark="true" size="sm" />
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-200">
                    <a href="{{ route('home') }}" class="hover:text-teal transition {{ request()->routeIs('home') ? 'text-white font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('catalog') }}" class="hover:text-teal transition {{ request()->routeIs('catalog', 'program.*') ? 'text-white font-semibold' : '' }}">Katalog</a>
                    <a href="{{ route('trainers') }}" class="hover:text-teal transition {{ request()->routeIs('trainers') ? 'text-white font-semibold' : '' }}">Trainer</a>
                    <a href="{{ route('corporate.form') }}" class="hover:text-teal transition {{ request()->routeIs('corporate.*') ? 'text-white font-semibold' : '' }}">Corporate</a>
                    <a href="{{ route('iht.form') }}" class="hover:text-teal transition {{ request()->routeIs('iht.*') ? 'text-white font-semibold' : '' }}">In-House</a>
                    <a href="{{ route('blog') }}" class="hover:text-teal transition {{ request()->routeIs('blog', 'post.*') ? 'text-white font-semibold' : '' }}">Blog</a>
                    <a href="{{ route('verify.certificate') }}" class="hover:text-teal transition {{ request()->routeIs('verify.*') ? 'text-white font-semibold' : '' }}">Verifikasi</a>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->canAccessBackoffice())
                            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-brandblue hover:bg-blue-700 text-white transition">Panel Admin</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="text-sm font-semibold px-3.5 py-2 rounded-lg bg-teal hover:bg-[#008583] text-white transition">Dashboard Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-xs text-slate-300 hover:text-white transition px-2 py-1">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-200 hover:text-white transition px-3 py-1.5">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold px-4 py-2 rounded-lg bg-teal hover:bg-[#008583] text-white transition shadow-sm">Daftar Gratis</a>
                    @endauth
                </div>

                <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-white/10" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-transition class="md:hidden bg-[#051530] border-t border-white/10 px-4 py-4 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block py-2 text-slate-200 hover:text-teal">Beranda</a>
            <a href="{{ route('catalog') }}" class="block py-2 text-slate-200 hover:text-teal">Katalog Program</a>
            <a href="{{ route('trainers') }}" class="block py-2 text-slate-200 hover:text-teal">Profil Trainer</a>
            <a href="{{ route('corporate.form') }}" class="block py-2 text-slate-200 hover:text-teal">Group Booking Corporate</a>
            <a href="{{ route('iht.form') }}" class="block py-2 text-slate-200 hover:text-teal">In-House Training</a>
            <a href="{{ route('blog') }}" class="block py-2 text-slate-200 hover:text-teal">Blog</a>
            <a href="{{ route('verify.certificate') }}" class="block py-2 text-slate-200 hover:text-teal">Verifikasi Sertifikat</a>
            <div class="pt-3 border-t border-white/10 flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center py-2 rounded-lg bg-teal text-white font-semibold">Dashboard</a>
                    @if(auth()->user()->canAccessBackoffice())
                        <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center py-2 rounded-lg bg-brandblue text-white font-semibold">Admin</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg border border-white/20 text-white">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-lg bg-teal text-white font-semibold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="no-print max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-red-500"></span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('warning'))
                <div class="rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div class="rounded-xl bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="no-print bg-navy text-slate-300 mt-16 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
            <div class="md:col-span-2">
                <x-brand-logo :dark="true" size="md" />
                <p class="mt-4 text-slate-400 max-w-md leading-relaxed">
                    Satu platform untuk belajar mandiri, mengikuti kelas live &amp; tatap muka, mengelola peserta perusahaan, dan memverifikasi sertifikat resmi secara publik.
                </p>
                <div class="mt-4 inline-flex items-center gap-2 text-xs text-teal bg-white/5 px-3 py-1.5 rounded-full border border-white/10">
                    <span>System Blueprint Draft 1.0 • Tahap 1 Initial Launch</span>
                </div>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-xs uppercase tracking-wider">Platform</h4>
                <ul class="space-y-2 text-slate-400">
                    <li><a href="{{ route('catalog') }}" class="hover:text-teal transition">Katalog Program</a></li>
                    <li><a href="{{ route('trainers') }}" class="hover:text-teal transition">Profil Trainer</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-teal transition">Blog &amp; Artikel</a></li>
                    <li><a href="{{ route('verify.certificate') }}" class="hover:text-teal transition">Verifikasi Sertifikat</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-xs uppercase tracking-wider">Korporasi &amp; B2B</h4>
                <ul class="space-y-2 text-slate-400">
                    <li><a href="{{ route('corporate.form') }}" class="hover:text-teal transition">Group Booking</a></li>
                    <li><a href="{{ route('iht.form') }}" class="hover:text-teal transition">In-House Training (IHT)</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-teal transition">Portal Peserta</a></li>
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-teal transition">Panel Admin &amp; Finance</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-slate-500">
            &copy; {{ now()->year }} Nirmana Creative Academy. Seluruh hak cipta dilindungi.
        </div>
    </footer>

</body>
</html>
