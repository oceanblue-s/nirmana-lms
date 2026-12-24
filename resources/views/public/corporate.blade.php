@extends('layouts.app')
@section('title', 'Group Booking Corporate — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">B2B Group Enrollment</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Formulir Peserta Grup &amp; Quotation Otomatis</h1>
        <p class="text-slate-300 text-sm mt-2">Isi data perusahaan dan daftar peserta untuk menerbitkan Quotation / Proforma Invoice secara instan.</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="POST" action="{{ route('corporate.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <h2 class="font-heading font-semibold text-navy border-b border-slate-100 pb-2">1. Informasi Perusahaan &amp; PIC HRD</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Nama Perusahaan *</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Bidang Industri</label>
                <input type="text" name="industry" value="{{ old('industry') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">NPWP (Opsional)</label>
                <input type="text" name="npwp" value="{{ old('npwp') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Nama PIC *</label>
                <input type="text" name="pic_name" value="{{ old('pic_name') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Email PIC *</label>
                <input type="email" name="pic_email" value="{{ old('pic_email') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Telepon / WA PIC *</label>
                <input type="text" name="pic_phone" value="{{ old('pic_phone') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
        </div>

        <h2 class="font-heading font-semibold text-navy border-b border-slate-100 pb-2 pt-3">2. Pilihan Program &amp; Daftar Peserta</h2>
        <div>
            <label class="block text-xs font-semibold text-navy mb-1.5">Pilih Program Pelatihan *</label>
            <select name="program_id" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
                @foreach($programs as $p)
                    <option value="{{ $p->id }}">{{ $p->title }} — Rp {{ number_format($p->corporate_price ?: $p->price, 0, ',', '.') }}/peserta ({{ $p->trainingMethod->name }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-navy mb-1.5">Daftar Peserta * <span class="font-normal text-slate-400">(1 baris per peserta: Nama Lengkap, email@perusahaan.com, Divisi)</span></label>
            <textarea name="participants_raw" rows="5" required placeholder="Andi Saputra, andi@perusahaan.com, Marketing&#10;Maya Puspita, maya@perusahaan.com, Creative&#10;Bima Santosa, bima@perusahaan.com, Sales" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-teal focus:outline-none">{{ old('participants_raw') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-navy mb-1.5">Catatan Penagihan</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">
            Terbitkan Quotation &amp; Proforma Invoice
        </button>
    </form>
</div>
@endsection
