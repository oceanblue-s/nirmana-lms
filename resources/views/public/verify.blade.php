@extends('layouts.app')
@section('title', 'Verifikasi Sertifikat Publik — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Validasi Resmi</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Verifikasi Keaslian Sertifikat</h1>
        <p class="text-slate-300 text-sm mt-2">Masukkan nomor sertifikat unik (contoh demo: <code class="bg-white/10 px-2 py-0.5 rounded text-[#66e0de]">NCA-2026-01001</code>)</p>

        <form method="GET" action="{{ route('verify.certificate') }}" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">
            <input type="text" name="nomor" value="{{ $code }}" placeholder="NCA-2026-XXXXX" class="flex-1 rounded-xl px-4 py-3 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
            <button type="submit" class="px-6 py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">Verifikasi</button>
        </form>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($searched)
        @if($certificate && $certificate->status === 'approved')
            <div class="bg-white rounded-2xl border-2 border-teal p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl">✓</div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sertifikat Terverifikasi Asli</div>
                        <h2 class="font-heading text-xl font-bold text-navy">{{ $certificate->certificate_number }}</h2>
                    </div>
                </div>
                <dl class="grid sm:grid-cols-2 gap-4 text-sm border-t border-slate-100 pt-5">
                    <div><dt class="text-slate-400 text-xs">Nama Penerima</dt><dd class="font-semibold text-navy mt-0.5">{{ $certificate->recipient_name }}</dd></div>
                    <div><dt class="text-slate-400 text-xs">Program Pelatihan</dt><dd class="font-semibold text-navy mt-0.5">{{ $certificate->program->title }}</dd></div>
                    <div><dt class="text-slate-400 text-xs">Nilai Akhir Evaluasi</dt><dd class="font-semibold text-teal mt-0.5">{{ $certificate->final_score ?? 100 }}/100</dd></div>
                    <div><dt class="text-slate-400 text-xs">Tanggal Persetujuan</dt><dd class="font-semibold text-navy mt-0.5">{{ $certificate->approved_at?->format('d M Y') ?? '-' }}</dd></div>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('certificate.show', $certificate->certificate_number) }}" class="inline-block px-5 py-2.5 rounded-xl bg-navy text-white text-xs font-semibold hover:bg-brandblue transition">Lihat &amp; Cetak Sertifikat PDF →</a>
                </div>
            </div>
        @elseif($certificate)
            <div class="bg-amber-50 rounded-2xl border border-amber-200 p-8 text-center">
                <h2 class="font-heading font-bold text-amber-900">Sertifikat Ditemukan — Status: {{ strtoupper(str_replace('_', ' ', $certificate->status)) }}</h2>
                <p class="text-sm text-amber-800 mt-1">Sertifikat ini masih menunggu persetujuan admin atau sedang tidak aktif.</p>
            </div>
        @else
            <div class="bg-red-50 rounded-2xl border border-red-200 p-8 text-center">
                <h2 class="font-heading font-bold text-red-900">Sertifikat Tidak Ditemukan</h2>
                <p class="text-sm text-red-700 mt-1">Nomor <strong>{{ $code }}</strong> tidak terdaftar pada sistem Nirmana Creative Academy.</p>
            </div>
        @endif
    @endif
</div>
@endsection
