@extends('layouts.app')
@section('title', 'Pengajuan In-House Training (IHT) — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Solusi Korporasi Custom</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Formulir In-House Training (IHT)</h1>
        <p class="text-slate-300 text-sm mt-2">Tim Sales kami akan menindaklanjuti melalui WhatsApp dan menyusun proposal sesuai kebutuhan organisasi Anda.</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="POST" action="{{ route('iht.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Nama Perusahaan / Instansi *</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Nama PIC *</label>
                <input type="text" name="pic_name" value="{{ old('pic_name') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Email Perusahaan *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">No. WhatsApp / Telepon *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxx" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-navy mb-1.5">Topik Pelatihan yang Dibutuhkan *</label>
            <input type="text" name="topic" value="{{ old('topic') }}" required placeholder="Contoh: Leadership untuk Supervisor, Brand Storytelling, dsb." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
        </div>

        <div class="grid sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Estimasi Jumlah Peserta *</label>
                <input type="number" name="participant_count" value="{{ old('participant_count', 20) }}" min="1" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Metode Pelatihan *</label>
                <select name="preferred_mode" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
                    <option value="offline">Tatap Muka (Offline)</option>
                    <option value="live_online">Live Online</option>
                    <option value="hybrid">Hybrid</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Rencana Tanggal</label>
                <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Lokasi / Kota</label>
                <input type="text" name="location" value="{{ old('location') }}" placeholder="Bandung / Jakarta / Online" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Kisaran Anggaran (Opsional)</label>
                <input type="text" name="budget_range" value="{{ old('budget_range') }}" placeholder="Contoh: Rp 25 - 40 Juta" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-navy mb-1.5">Catatan Tambahan</label>
            <textarea name="notes" rows="3" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition shadow-sm">
            Kirim Pengajuan IHT
        </button>
    </form>
</div>
@endsection
