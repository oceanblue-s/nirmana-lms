@extends('layouts.admin')
@section('header', 'Check-in Kehadiran Tiket QR')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-navy mb-2">Validasi / Scan Tiket</h2>
        <p class="text-xs text-slate-500 mb-4">Masukkan kode tiket peserta (contoh demo: <code>NRM-TKT-ALYA01</code>).</p>
        <form method="POST" action="{{ route('admin.checkin.process') }}" class="space-y-3">
            @csrf
            <input type="text" name="ticket_code" required placeholder="NRM-TKT-XXXXXX" class="w-full rounded-xl border border-slate-200 px-4 py-3 font-mono text-sm uppercase focus:ring-2 focus:ring-teal focus:outline-none">
            <button type="submit" class="w-full py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">Proses Check-in Kehadiran</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-navy mb-4">Riwayat Check-in Terbaru</h2>
        <div class="space-y-2 text-xs">
            @forelse($recentCheckIns as $ci)
                <div class="flex items-center justify-between p-3 rounded-xl bg-offwhite border border-slate-200">
                    <div>
                        <div class="font-semibold text-navy">{{ $ci->ticket->user->name }} ({{ $ci->ticket->ticket_code }})</div>
                        <div class="text-slate-500">{{ $ci->ticket->enrollment->program->title }}</div>
                    </div>
                    <div class="text-right text-slate-400">{{ $ci->checked_in_at->format('d M Y H:i') }}</div>
                </div>
            @empty
                <p class="text-slate-400">Belum ada aktivitas check-in.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
