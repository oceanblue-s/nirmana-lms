@extends('layouts.app')
@section('title', 'Katalog Program — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Katalog Pelatihan</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Temukan Program Sesuai Kebutuhan Anda</h1>
        <p class="text-slate-300 text-sm mt-2">Pilih pembelajaran mandiri (LMS), kelas live interaktif, atau workshop tatap muka.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" action="{{ route('catalog') }}" class="bg-white rounded-2xl border border-slate-200 p-4 mb-8 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 shadow-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari program pelatihan..." class="lg:col-span-2 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
        <select name="kategori" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected(request('kategori') === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="metode" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            <option value="">Semua Metode</option>
            @foreach($methods as $m)
                <option value="{{ $m->code }}" @selected(request('metode') === $m->code)>{{ $m->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm px-4 py-2.5 transition">Filter Program</button>
    </form>

    @if($programs->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-500">Belum ada program yang sesuai filter Anda.</p>
            <a href="{{ route('catalog') }}" class="inline-block mt-4 text-sm font-semibold text-teal hover:underline">Reset Filter</a>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($programs as $program)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-32 p-5 flex flex-col justify-between text-white
                        {{ $program->trainingMethod->code === 'self_paced' ? 'bg-gradient-to-br from-teal to-[#007371]' : ($program->trainingMethod->code === 'live_online' ? 'bg-gradient-to-br from-brandblue to-navy' : 'bg-gradient-to-br from-navy to-[#123366]') }}">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-semibold uppercase tracking-wider bg-white/20 px-2.5 py-1 rounded-full">{{ $program->trainingMethod->name }}</span>
                            <span class="text-xs">{{ $program->level }}</span>
                        </div>
                        <span class="text-xs text-white/85">{{ $program->category->name }}</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-heading font-semibold text-navy text-lg leading-snug">
                            <a href="{{ route('program.detail', $program->slug) }}" class="hover:text-teal transition">{{ $program->title }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $program->summary }}</p>
                        <div class="mt-4 text-xs text-slate-500 flex flex-wrap gap-2">
                            <span>{{ $program->duration_hours }} Jam</span>
                            <span>•</span>
                            <span>Akses {{ $program->access_duration_days }} hari</span>
                            <span>•</span>
                            <span>{{ $program->trainer?->name }}</span>
                        </div>
                        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-slate-400">Harga B2C</div>
                                <div class="font-heading font-bold text-navy">{{ $program->formatted_price }}</div>
                            </div>
                            <a href="{{ route('program.detail', $program->slug) }}" class="px-4 py-2 rounded-xl bg-teal hover:bg-[#008583] text-white text-xs font-semibold transition">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
