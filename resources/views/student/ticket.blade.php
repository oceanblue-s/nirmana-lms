@extends('layouts.app')
@section('title', 'Tiket QR Kehadiran — ' . $ticket->ticket_code)

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-lg">
        <div class="bg-navy text-white p-6 text-center">
            <x-brand-logo :dark="true" size="sm" />
            <div class="mt-3 text-xs font-semibold uppercase tracking-widest text-[#66e0de]">E-Ticket Kehadiran</div>
            <h1 class="font-heading text-xl font-bold mt-1">{{ $ticket->enrollment->program->title }}</h1>
        </div>
        <div class="p-8 text-center">
            <div class="inline-block">{!! $qrSvg !!}</div>
            <div class="mt-4 font-mono text-lg font-bold tracking-widest text-navy">{{ $ticket->ticket_code }}</div>
            <span class="inline-block mt-2 text-xs font-bold uppercase px-3 py-1 rounded-full {{ $ticket->status === 'checked_in' ? 'bg-emerald-100 text-emerald-700' : 'bg-teal/15 text-teal' }}">
                {{ $ticket->status === 'checked_in' ? 'SUDAH CHECK-IN' : 'TIKET AKTIF' }}
            </span>

            <dl class="mt-6 pt-5 border-t border-slate-100 text-left text-xs space-y-2">
                <div class="flex justify-between"><dt class="text-slate-400">Peserta</dt><dd class="font-semibold text-navy">{{ $ticket->user->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Metode</dt><dd class="font-semibold text-navy">{{ $ticket->enrollment->program->trainingMethod->name }}</dd></div>
                @if($ticket->schedule)
                    <div class="flex justify-between"><dt class="text-slate-400">Jadwal</dt><dd class="font-semibold text-navy">{{ $ticket->schedule->start_at->format('d M Y, H:i') }} WIB</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-400">Lokasi</dt><dd class="font-semibold text-navy text-right max-w-[60%]">{{ $ticket->schedule->location }}</dd></div>
                @endif
            </dl>

            <button onclick="window.print()" class="no-print mt-6 w-full py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white text-sm font-semibold transition">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
@endsection
