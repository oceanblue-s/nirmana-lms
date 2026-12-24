@extends('layouts.app')
@section('title', $program->title . ' — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-teal text-white">{{ $program->trainingMethod->name }}</span>
                <span class="text-xs px-3 py-1 rounded-full bg-white/10 text-slate-200">{{ $program->category->name }}</span>
                <span class="text-xs px-3 py-1 rounded-full bg-white/10 text-slate-200">Level: {{ $program->level }}</span>
            </div>
            <h1 class="font-heading text-3xl sm:text-4xl font-bold leading-tight">{{ $program->title }}</h1>
            <p class="mt-3 text-slate-300 text-base sm:text-lg">{{ $program->subtitle }}</p>
            <div class="mt-6 flex flex-wrap gap-6 text-sm text-slate-200">
                <span>Durasi: <strong>{{ $program->duration_hours }} Jam</strong></span>
                <span>Masa Akses: <strong>{{ $program->access_duration_days }} Hari</strong></span>
                <span>Kelulusan Kuis: <strong>{{ $program->passing_score }}/100</strong></span>
                <span>Trainer: <strong>{{ $program->trainer?->name ?? 'Tim Nirmana' }}</strong></span>
            </div>
        </div>
        <div class="lg:col-span-4 bg-white text-slate-800 rounded-2xl p-6 shadow-xl">
            <div class="text-xs text-slate-400 uppercase font-semibold">Investasi Individu (B2C)</div>
            <div class="font-heading text-3xl font-bold text-navy mt-1">{{ $program->formatted_price }}</div>
            @if($program->corporate_price)
                <div class="text-xs text-teal font-medium mt-1">Harga Corporate / Grup: Rp {{ number_format($program->corporate_price, 0, ',', '.') }} / peserta</div>
            @endif

            @if($isEnrolled)
                <a href="{{ route('lms.learn', $program->slug) }}" class="mt-5 block text-center w-full py-3 rounded-xl bg-brandblue hover:bg-blue-800 text-white font-semibold text-sm transition">
                    Lanjutkan Belajar di LMS →
                </a>
            @elseif($program->schedules->isNotEmpty())
                <a href="{{ route('checkout.show', $program->schedules->first()->id) }}" class="mt-5 block text-center w-full py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">
                    Daftar Program Sekarang
                </a>
            @endif
            <a href="{{ route('corporate.form') }}" class="mt-3 block text-center w-full py-2.5 rounded-xl border border-slate-200 hover:border-teal text-navy font-semibold text-xs transition">
                Ajukan Group Booking Perusahaan
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <h2 class="font-heading text-xl font-bold text-navy mb-3">Tentang Program</h2>
            <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $program->description }}</div>

            @if($program->learning_outcomes)
                <h3 class="font-heading font-semibold text-navy mt-6 mb-3">Hasil Belajar yang Dicapai</h3>
                <ul class="grid sm:grid-cols-2 gap-3">
                    @foreach($program->learning_outcomes as $outcome)
                        <li class="flex items-start gap-2.5 text-sm text-slate-700">
                            <span class="w-5 h-5 rounded-full bg-teal/15 text-teal flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                            <span>{{ $outcome }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Curriculum --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-heading text-xl font-bold text-navy">Kurikulum &amp; Silabus</h2>
                <span class="text-xs text-slate-500">{{ $program->modules->count() }} Modul • {{ $program->totalLessonsCount() }} Materi</span>
            </div>
            <div class="space-y-4">
                @foreach($program->modules as $module)
                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <div class="bg-offwhite px-4 py-3 border-b border-slate-200">
                            <h3 class="font-semibold text-navy text-sm">{{ $module->title }}</h3>
                            @if($module->description)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $module->description }}</p>
                            @endif
                        </div>
                        <ul class="divide-y divide-slate-100">
                            @foreach($module->lessons as $lesson)
                                <li class="px-4 py-3 flex items-center justify-between text-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-brandblue/10 text-brandblue">{{ $lesson->type }}</span>
                                        <span class="text-slate-700">{{ $lesson->title }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">{{ $lesson->duration_minutes }} mnt</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-6">
        {{-- Schedules --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-heading font-bold text-navy mb-4">Jadwal &amp; Kuota</h3>
            <div class="space-y-3">
                @foreach($program->schedules as $schedule)
                    <div class="p-4 rounded-xl border border-slate-200 bg-offwhite">
                        <div class="font-semibold text-sm text-navy">{{ $schedule->batch_name }}</div>
                        <div class="text-xs text-slate-500 mt-1">{{ $schedule->start_at->format('d M Y, H:i') }} WIB</div>
                        <div class="text-xs text-slate-500">{{ $schedule->location }}</div>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs font-medium text-teal">Sisa kuota: {{ $schedule->remaining_quota }}/{{ $schedule->quota }}</span>
                            <a href="{{ route('checkout.show', $schedule->id) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-navy text-white hover:bg-brandblue transition">Pilih</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Trainer --}}
        @if($program->trainer)
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-heading font-bold text-navy mb-4">Trainer Pengampu</h3>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-brandblue text-white font-bold flex items-center justify-center">{{ $program->trainer->initials() }}</div>
                    <div>
                        <div class="font-semibold text-navy text-sm">{{ $program->trainer->name }}</div>
                        <div class="text-xs text-teal">{{ $program->trainer->trainerProfile?->headline ?? $program->trainer->job_title }}</div>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-600 leading-relaxed">{{ $program->trainer->trainerProfile?->bio }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
