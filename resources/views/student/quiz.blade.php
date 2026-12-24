@extends('layouts.app')
@section('title', $quiz->title . ' — Evaluasi LMS')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('lms.learn', $program->slug) }}" class="text-xs font-semibold text-brandblue hover:text-teal">← Kembali ke Ruang Belajar</a>

    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-5">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal">Kuis Evaluasi</span>
                <h1 class="font-heading text-2xl font-bold text-navy mt-1">{{ $quiz->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">{{ $quiz->description }}</p>
            </div>
            <div class="text-right text-xs">
                <div class="font-semibold text-navy">Syarat Lulus: {{ $quiz->passing_score }}/100</div>
                <div class="text-slate-500 mt-0.5">Percobaan: {{ $attempts->count() }} / {{ $quiz->max_attempts }}</div>
            </div>
        </div>

        @if($cooldownUntil)
            <div class="mt-5 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                Jeda cooldown aktif. Anda dapat mencoba kembali pada <strong>{{ $cooldownUntil->format('H:i') }} WIB</strong>.
            </div>
        @endif

        @if($canAttempt)
            <form method="POST" action="{{ route('lms.quiz.submit', [$program->slug, $quiz->id]) }}" class="mt-6 space-y-6">
                @csrf
                @foreach($quiz->questions as $idx => $q)
                    <div class="p-5 rounded-xl bg-offwhite border border-slate-200">
                        <div class="font-semibold text-sm text-navy mb-3">{{ $idx + 1 }}. {{ $q->question_text }}</div>
                        <div class="space-y-2">
                            @foreach($q->options as $opt)
                                <label class="flex items-start gap-3 p-3 rounded-lg bg-white border border-slate-200 hover:border-teal cursor-pointer text-sm">
                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt['key'] }}" required class="mt-1 text-teal focus:ring-teal">
                                    <span><strong>{{ $opt['key'] }}.</strong> {{ $opt['text'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <button type="submit" class="w-full py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">
                    Kirim Jawaban &amp; Hitung Nilai
                </button>
            </form>
        @elseif($attempts->where('is_passed', true)->isNotEmpty())
            <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-6 text-center">
                <div class="text-lg font-heading font-bold text-emerald-800">Anda Sudah Lulus Kuis Ini!</div>
                <div class="text-sm text-emerald-700 mt-1">Nilai tertinggi: <strong>{{ $attempts->max('score') }}/100</strong></div>
            </div>
        @endif

        @if($attempts->isNotEmpty())
            <div class="mt-8 pt-6 border-t border-slate-100">
                <h2 class="font-heading font-semibold text-sm text-navy mb-3">Riwayat Percobaan</h2>
                <div class="space-y-2 text-xs">
                    @foreach($attempts as $att)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-offwhite border border-slate-200">
                            <span>Percobaan #{{ $att->attempt_number }} • {{ $att->submitted_at?->format('d M Y H:i') }}</span>
                            <span class="font-bold {{ $att->is_passed ? 'text-emerald-700' : 'text-red-600' }}">{{ $att->score }}/100 ({{ $att->is_passed ? 'LULUS' : 'BELUM LULUS' }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
