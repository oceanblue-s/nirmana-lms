@extends('layouts.app')
@section('title', 'Nirmana Creative Academy — LMS & Corporate Training Platform')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-br from-navy via-[#0a2a5c] to-brandblue text-white">
    <div class="absolute inset-0 opacity-20 pointer-events-none"
         style="background-image: radial-gradient(circle at 80% 20%, #009E9C 0%, transparent 45%), radial-gradient(circle at 15% 85%, #07539A 0%, transparent 45%);"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider uppercase px-3 py-1 rounded-full bg-white/10 text-[#66e0de] border border-white/15 mb-5">
                Platform Pelatihan B2C &amp; B2B Terpadu
            </span>
            <h1 class="font-heading text-3xl sm:text-5xl font-bold leading-tight">
                Satu Platform untuk Belajar, Melatih Tim &amp; Verifikasi Sertifikat.
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Satukan katalog program, pembelajaran mandiri (LMS), kelas live interaktif, pelatihan tatap muka bertiket QR, hingga pengajuan corporate training dalam satu ekosistem modern.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="px-6 py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm shadow-lg shadow-teal/25 transition">
                    Jelajahi Katalog Program
                </a>
                <a href="{{ route('iht.form') }}" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 transition">
                    Ajukan In-House Training
                </a>
            </div>
            <div class="mt-10 grid grid-cols-3 gap-6 max-w-lg border-t border-white/15 pt-6">
                <div>
                    <div class="font-heading text-2xl font-bold text-white">3</div>
                    <div class="text-xs text-slate-300 mt-0.5">Metode Belajar</div>
                </div>
                <div>
                    <div class="font-heading text-2xl font-bold text-[#66e0de]">75/100</div>
                    <div class="text-xs text-slate-300 mt-0.5">Standar Kelulusan</div>
                </div>
                <div>
                    <div class="font-heading text-2xl font-bold text-white">QR</div>
                    <div class="text-xs text-slate-300 mt-0.5">Tiket &amp; Verifikasi</div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Alur Platform Terintegrasi</span>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-teal/30 text-white">Draft 1.0 Live</span>
                </div>
                <div class="space-y-3 text-sm">
                    @foreach([
                        ['1', 'Katalog & Jadwal', 'Self-paced LMS, Live Online & Workshop Tatap Muka'],
                        ['2', 'Checkout & Corporate', 'Transfer manual, Midtrans-ready, Invoice & Quotation'],
                        ['3', 'LMS & Evaluasi', 'Video/PDF berurutan, progres tersimpan, kuis 3 percobaan'],
                        ['4', 'Tiket QR & Sertifikat', 'Check-in kehadiran & verifikasi sertifikat publik'],
                    ] as [$num, $title, $desc])
                        <div class="flex items-start gap-3.5 p-3 rounded-xl bg-white/5 border border-white/10">
                            <span class="w-7 h-7 rounded-lg bg-teal text-white font-bold text-xs flex items-center justify-center shrink-0">{{ $num }}</span>
                            <div>
                                <div class="font-semibold text-white">{{ $title }}</div>
                                <div class="text-xs text-slate-300 mt-0.5">{{ $desc }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3 Training Methods --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
    <div class="grid md:grid-cols-3 gap-5">
        @foreach($methods as $method)
            <a href="{{ route('catalog', ['metode' => $method->code]) }}" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 hover:border-teal hover:shadow-md transition group">
                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full mb-3
                    {{ $method->code === 'self_paced' ? 'bg-teal/10 text-teal' : ($method->code === 'live_online' ? 'bg-brandblue/10 text-brandblue' : 'bg-navy/10 text-navy') }}">
                    {{ $method->name }}
                </span>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $method->description }}</p>
                <span class="inline-block mt-3 text-xs font-semibold text-brandblue group-hover:text-teal transition">Lihat kelas →</span>
            </a>
        @endforeach
    </div>
</section>

{{-- Featured Programs --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-teal">Katalog Unggulan</span>
            <h2 class="font-heading text-2xl sm:text-3xl font-bold text-navy mt-1">Program Pelatihan Terpopuler</h2>
        </div>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold text-brandblue hover:text-teal transition">Lihat Semua Program →</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredPrograms as $program)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                <div class="h-36 p-5 flex flex-col justify-between text-white
                    {{ $program->trainingMethod->code === 'self_paced' ? 'bg-gradient-to-br from-teal to-[#007371]' : ($program->trainingMethod->code === 'live_online' ? 'bg-gradient-to-br from-brandblue to-navy' : 'bg-gradient-to-br from-navy to-[#123366]') }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-semibold uppercase tracking-wider bg-white/20 backdrop-blur px-2.5 py-1 rounded-full">
                            {{ $program->trainingMethod->name }}
                        </span>
                        <span class="text-[11px] font-medium text-white/90">{{ $program->level }}</span>
                    </div>
                    <div class="text-xs text-white/85">{{ $program->category->name }}</div>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-heading font-semibold text-navy leading-snug line-clamp-2">
                        <a href="{{ route('program.detail', $program->slug) }}" class="hover:text-teal transition">{{ $program->title }}</a>
                    </h3>
                    <p class="mt-2 text-xs text-slate-500 line-clamp-2">{{ $program->summary }}</p>
                    <div class="mt-4 text-xs text-slate-500 flex items-center gap-3">
                        <span>{{ $program->duration_hours }} Jam</span>
                        <span>•</span>
                        <span>{{ $program->trainer?->name ?? 'Tim Nirmana' }}</span>
                    </div>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[10px] text-slate-400">Investasi</div>
                            <div class="font-heading font-bold text-navy text-sm">{{ $program->formatted_price }}</div>
                        </div>
                        <a href="{{ route('program.detail', $program->slug) }}" class="text-xs font-semibold px-3 py-2 rounded-lg bg-teal hover:bg-[#008583] text-white transition">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Corporate & IHT CTA Banner --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-navy rounded-3xl p-8 sm:p-12 text-white grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-8">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Solusi B2B &amp; Korporasi</span>
            <h2 class="font-heading text-2xl sm:text-3xl font-bold mt-2">Latih Seluruh Tim dengan Group Booking &amp; In-House Training</h2>
            <p class="mt-3 text-slate-300 text-sm sm:text-base max-w-2xl">
                Daftarkan peserta grup dengan Quotation &amp; Proforma Invoice otomatis, atau ajukan kurikulum khusus In-House Training yang disesuaikan kebutuhan perusahaan Anda.
            </p>
        </div>
        <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
            <a href="{{ route('corporate.form') }}" class="text-center px-5 py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">
                Formulir Group Booking
            </a>
            <a href="{{ route('iht.form') }}" class="text-center px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 transition">
                Ajukan In-House Training
            </a>
        </div>
    </div>
</section>

{{-- Trainers --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-teal">Praktisi Berpengalaman</span>
            <h2 class="font-heading text-2xl sm:text-3xl font-bold text-navy mt-1">Trainer &amp; Fasilitator</h2>
        </div>
        <a href="{{ route('trainers') }}" class="text-sm font-semibold text-brandblue hover:text-teal transition">Semua Trainer →</a>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($trainers as $tp)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brandblue to-teal text-white font-heading font-bold text-lg flex items-center justify-center shrink-0">
                        {{ $tp->user->initials() }}
                    </div>
                    <div>
                        <h3 class="font-heading font-semibold text-navy">{{ $tp->user->name }}</h3>
                        <p class="text-xs text-teal font-medium">{{ $tp->headline }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-600 line-clamp-3">{{ $tp->bio }}</p>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 flex justify-between">
                    <span>{{ $tp->specialization }}</span>
                    <span class="font-semibold text-navy">{{ $tp->experience_years }} Thn</span>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Latest Blog --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-teal">Wawasan Terbaru</span>
            <h2 class="font-heading text-2xl font-bold text-navy mt-1">Artikel &amp; Insight</h2>
        </div>
        <a href="{{ route('blog') }}" class="text-sm font-semibold text-brandblue hover:text-teal transition">Semua Artikel →</a>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
        @foreach($posts as $post)
            <a href="{{ route('post.detail', $post->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-teal transition block">
                <div class="text-xs font-semibold text-teal uppercase tracking-wider">{{ $post->category }}</div>
                <h3 class="font-heading font-semibold text-lg text-navy mt-2">{{ $post->title }}</h3>
                <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $post->excerpt }}</p>
                <div class="text-xs text-slate-400 mt-4">{{ $post->author?->name }} • {{ $post->published_at?->format('d M Y') }}</div>
            </a>
        @endforeach
    </div>
</section>
@endsection
