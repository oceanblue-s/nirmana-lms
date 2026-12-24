@extends('layouts.app')
@section('title', 'LMS: ' . $program->title)

@section('content')
<div class="bg-navy text-white py-5 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs text-[#66e0de] hover:underline">← Kembali ke Dashboard</a>
            <h1 class="font-heading text-xl font-bold mt-1">{{ $program->title }}</h1>
        </div>
        @if($enrollment)
            <div class="flex items-center gap-4 min-w-[200px]">
                <div class="flex-1">
                    <div class="flex justify-between text-[11px] mb-1">
                        <span class="text-slate-300">Progres</span>
                        <span class="font-bold text-[#66e0de]">{{ $enrollment->progress_percent }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-white/15 overflow-hidden">
                        <div class="h-full bg-teal" style="width: {{ $enrollment->progress_percent }}%"></div>
                    </div>
                </div>
                @if($enrollment->certificate && $enrollment->certificate->status === 'approved')
                    <a href="{{ route('certificate.show', $enrollment->certificate->certificate_number) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-teal text-white">Sertifikat</a>
                @endif
            </div>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid lg:grid-cols-12 gap-6">
    {{-- Sidebar Curriculum --}}
    <aside class="lg:col-span-4 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-4 py-3 bg-offwhite border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-navy">
                Daftar Modul &amp; Materi
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($program->modules as $module)
                    <div class="p-3 bg-slate-50/70">
                        <div class="text-xs font-bold text-navy">{{ $module->title }}</div>
                    </div>
                    @foreach($module->lessons as $lesson)
                        @php
                            $done = in_array($lesson->id, $completedIds, true);
                            $unlocked = in_array($lesson->id, $unlockedIds, true) || auth()->user()->isAdmin();
                            $active = $currentLesson && $currentLesson->id === $lesson->id;
                        @endphp
                        <div class="px-4 py-3 text-sm flex items-center justify-between gap-2 {{ $active ? 'bg-teal/10 border-l-4 border-teal' : '' }}">
                            @if($unlocked)
                                <a href="{{ route('lms.learn', [$program->slug, $lesson->id]) }}" class="flex-1 flex items-center gap-2.5 {{ $active ? 'font-semibold text-navy' : 'text-slate-700 hover:text-teal' }}">
                                    <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0 {{ $done ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $done ? '✓' : '•' }}
                                    </span>
                                    <span class="line-clamp-1">{{ $lesson->title }}</span>
                                </a>
                            @else
                                <div class="flex-1 flex items-center gap-2.5 text-slate-400 cursor-not-allowed">
                                    <span class="w-5 h-5 rounded-full text-[10px] bg-slate-100 flex items-center justify-center shrink-0">🔒</span>
                                    <span class="line-clamp-1">{{ $lesson->title }}</span>
                                </div>
                            @endif
                            <span class="text-[10px] uppercase text-slate-400 shrink-0">{{ $lesson->type }}</span>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- Quizzes --}}
        @if($program->quizzes->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="text-xs font-bold uppercase tracking-wider text-navy mb-3">Evaluasi &amp; Kuis</div>
                <div class="space-y-2">
                    @foreach($program->quizzes as $quiz)
                        @php $passed = $quiz->attempts->where('is_passed', true)->isNotEmpty(); @endphp
                        <a href="{{ route('lms.quiz.show', [$program->slug, $quiz->id]) }}" class="block p-3 rounded-xl border border-slate-200 hover:border-teal transition">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-navy">{{ $quiz->title }}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $passed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $passed ? 'LULUS' : 'BELUM' }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-500 mt-1">Min. {{ $quiz->passing_score }}/100 • Maks. {{ $quiz->max_attempts }} percobaan</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Assignments --}}
        @if($program->assignments->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="text-xs font-bold uppercase tracking-wider text-navy mb-3">Tugas Program</div>
                @foreach($program->assignments as $assignment)
                    @php $sub = $assignment->submissions->first(); @endphp
                    <div class="p-3 rounded-xl bg-offwhite border border-slate-200 text-xs">
                        <div class="font-semibold text-navy">{{ $assignment->title }}</div>
                        <p class="text-slate-600 mt-1">{{ $assignment->instructions }}</p>
                        @if($sub)
                            <div class="mt-2 inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-semibold">Sudah Dikirim ({{ strtoupper($sub->status) }})</div>
                        @endif
                        <form method="POST" action="{{ route('lms.assignment.submit', [$program->slug, $assignment->id]) }}" class="mt-3 space-y-2">
                            @csrf
                            <textarea name="submission_text" rows="2" required placeholder="Tulis ringkasan pengerjaan tugas..." class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-xs">{{ $sub?->submission_text }}</textarea>
                            <input type="url" name="submission_url" value="{{ $sub?->submission_url }}" placeholder="https://... (tautan Figma/Drive opsional)" class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs">
                            <button type="submit" class="w-full py-1.5 rounded-lg bg-brandblue hover:bg-blue-800 text-white font-semibold transition">Kirim Tugas</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </aside>

    {{-- Main Lesson Content --}}
    <section class="lg:col-span-8">
        @if($currentLesson)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                @if($currentLesson->type === 'video' && $currentLesson->video_url)
                    <div class="aspect-video bg-slate-900">
                        <iframe src="{{ $currentLesson->video_url }}" class="w-full h-full" allowfullscreen></iframe>
                    </div>
                @elseif($currentLesson->type === 'live_link' && $currentLesson->video_url)
                    <div class="p-8 bg-gradient-to-r from-brandblue to-navy text-white">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Sesi Live Online</span>
                        <h2 class="font-heading text-2xl font-bold mt-1">{{ $currentLesson->title }}</h2>
                        <a href="{{ $currentLesson->video_url }}" target="_blank" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-teal text-white text-sm font-semibold">Gabung Ruang Live →</a>
                    </div>
                @elseif($currentLesson->type === 'pdf')
                    <div class="p-8 bg-offwhite border-b border-slate-200 flex items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-brandblue">Modul PDF / Workbook</span>
                            <h2 class="font-heading text-xl font-bold text-navy mt-1">{{ $currentLesson->title }}</h2>
                        </div>
                        <span class="px-4 py-2 rounded-xl bg-navy text-white text-xs font-semibold">Dokumen PDF Siap Diunduh</span>
                    </div>
                @endif

                <div class="p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-teal/10 text-teal">{{ $currentLesson->type }}</span>
                        <span class="text-xs text-slate-400">Estimasi {{ $currentLesson->duration_minutes }} menit</span>
                    </div>
                    <h2 class="font-heading text-2xl font-bold text-navy">{{ $currentLesson->title }}</h2>
                    <div class="mt-4 text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $currentLesson->content }}</div>

                    @if($enrollment)
                        @php $isDone = in_array($currentLesson->id, $completedIds, true); @endphp
                        <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            @if($isDone)
                                <div class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl">
                                    ✓ Materi ini telah Anda selesaikan
                                </div>
                            @else
                                <form method="POST" action="{{ route('lms.lesson.complete', [$program->slug, $currentLesson->id]) }}">
                                    @csrf
                                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition shadow-sm">
                                        Tandai Selesai &amp; Lanjutkan →
                                    </button>
                                </form>
                            @endif

                            @if($enrollment->certificate && $enrollment->certificate->status === 'pending_approval')
                                <span class="text-xs text-amber-700 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200">
                                    Sertifikat sedang menunggu persetujuan Admin
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
