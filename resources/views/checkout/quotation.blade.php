@extends('layouts.app')
@section('title', 'Quotation ' . $quotation->quotation_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <x-brand-logo size="md" />
                <div class="text-xs text-slate-500 mt-2">Corporate Training Quotation / Proforma</div>
            </div>
            <div class="text-right">
                <div class="text-xs uppercase tracking-widest text-teal font-bold">Quotation</div>
                <div class="font-mono font-bold text-navy text-lg">{{ $quotation->quotation_number }}</div>
                <div class="text-xs text-slate-500">Berlaku hingga: {{ $quotation->valid_until->format('d M Y') }}</div>
            </div>
        </div>

        <div class="py-6 grid sm:grid-cols-2 gap-6 text-sm">
            <div>
                <div class="text-xs text-slate-400 uppercase font-semibold">Perusahaan</div>
                <div class="font-semibold text-navy mt-1">{{ $quotation->company?->name }}</div>
                <div class="text-xs text-slate-500">PIC: {{ $quotation->groupBooking?->pic_name }} ({{ $quotation->groupBooking?->pic_email }})</div>
            </div>
            <div class="sm:text-right">
                <div class="text-xs text-slate-400 uppercase font-semibold">Kode Group Booking</div>
                <div class="font-mono font-bold text-navy mt-1">{{ $quotation->groupBooking?->booking_code }}</div>
                <div class="text-xs text-teal font-semibold">{{ $quotation->groupBooking?->participant_count }} Peserta</div>
            </div>
        </div>

        @if($quotation->groupBooking)
            <div class="p-4 rounded-xl bg-offwhite border border-slate-200 mb-6">
                <div class="font-heading font-bold text-navy">{{ $quotation->groupBooking->program->title }}</div>
                <div class="text-xs text-slate-500 mt-1">Estimasi Total: <strong class="text-navy">Rp {{ number_format($quotation->amount, 0, ',', '.') }}</strong></div>
            </div>

            <div class="mb-6">
                <div class="text-xs uppercase font-bold text-navy mb-2">Daftar Peserta</div>
                <div class="grid sm:grid-cols-2 gap-2 text-xs">
                    @foreach($quotation->groupBooking->participants as $p)
                        <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                            <div class="font-semibold text-navy">{{ $p->name }}</div>
                            <div class="text-slate-500">{{ $p->email }} • {{ $p->division }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <p class="text-xs text-slate-500 border-t border-slate-100 pt-4">{{ $quotation->terms }}</p>

        <div class="no-print mt-6 flex justify-between">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-brandblue hover:text-teal">← Beranda</a>
            <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-teal text-white text-xs font-semibold hover:bg-[#008583] transition">Cetak Quotation PDF</button>
        </div>
    </div>
</div>
@endsection
