@extends('layouts.app')
@section('title', 'Sertifikat ' . $certificate->certificate_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl border-[10px] border-double border-navy p-8 sm:p-14 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-teal/10 rounded-bl-full pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-brandblue/10 rounded-tr-full pointer-events-none"></div>

        <div class="relative text-center">
            <x-brand-logo size="lg" />
            <div class="mt-6 text-xs font-bold uppercase tracking-[0.3em] text-teal">Sertifikat Kelulusan</div>
            <p class="mt-4 text-sm text-slate-500">Dengan bangga diberikan kepada:</p>
            <h1 class="font-heading text-3xl sm:text-5xl font-bold text-navy mt-2">{{ $certificate->recipient_name }}</h1>
            <div class="w-32 h-1 bg-teal mx-auto my-5 rounded-full"></div>
            <p class="text-sm text-slate-600 max-w-xl mx-auto leading-relaxed">
                Telah berhasil menyelesaikan seluruh materi dan memenuhi standar evaluasi pada program pelatihan:
            </p>
            <h2 class="font-heading text-xl sm:text-2xl font-bold text-brandblue mt-2">{{ $certificate->program->title }}</h2>
            <p class="text-xs text-slate-500 mt-2">
                Nilai Akhir: <strong>{{ $certificate->final_score ?? 100 }}/100</strong> • Durasi: <strong>{{ $certificate->program->duration_hours }} Jam</strong>
            </p>

            <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-6 text-left">
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400">Nomor Sertifikat Unik</div>
                    <div class="font-mono font-bold text-navy text-sm">{{ $certificate->certificate_number }}</div>
                    <div class="text-[11px] text-slate-500 mt-1">
                        Status: <strong class="{{ $certificate->status === 'approved' ? 'text-emerald-700' : 'text-amber-600' }}">{{ strtoupper(str_replace('_', ' ', $certificate->status)) }}</strong>
                        @if($certificate->approved_at) • Disetujui {{ $certificate->approved_at->format('d M Y') }} @endif
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="font-heading font-bold text-navy text-sm">{{ $certificate->approver?->name ?? 'Manajemen Akademik' }}</div>
                        <div class="text-xs text-slate-500">Nirmana Creative Academy</div>
                    </div>
                    <div class="shrink-0">{!! $qrSvg !!}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="no-print mt-6 flex justify-center gap-3">
        <button onclick="window.print()" class="px-6 py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white text-sm font-semibold transition">Cetak / Simpan PDF</button>
        <a href="{{ route('verify.certificate', $certificate->certificate_number) }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-navy text-sm font-semibold hover:border-navy transition">Cek Verifikasi Publik</a>
    </div>
</div>
@endsection
