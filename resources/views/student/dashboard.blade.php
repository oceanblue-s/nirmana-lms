@extends('layouts.app')
@section('title', 'Dashboard Peserta — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs text-[#66e0de] font-semibold uppercase tracking-wider">Portal Peserta</div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold mt-1">Halo, {{ $user->name }}</h1>
            <p class="text-slate-300 text-sm mt-1">Pantau progres kelas, jadwal pelatihan, tiket QR, transaksi, dan sertifikat Anda.</p>
        </div>
        <a href="{{ route('catalog') }}" class="self-start px-4 py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white text-xs font-semibold transition">
            + Cari Program Baru
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- KPI Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="text-xs text-slate-500">Kelas Aktif</div>
            <div class="font-heading text-2xl font-bold text-navy mt-1">{{ $enrollments->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="text-xs text-slate-500">Rata-rata Progres</div>
            <div class="font-heading text-2xl font-bold text-teal mt-1">{{ $enrollments->count() ? (int) round($enrollments->avg('progress_percent')) : 0 }}%</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="text-xs text-slate-500">Sertifikat</div>
            <div class="font-heading text-2xl font-bold text-brandblue mt-1">{{ $certificates->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="text-xs text-slate-500">Transaksi</div>
            <div class="font-heading text-2xl font-bold text-navy mt-1">{{ $orders->count() }}</div>
        </div>
    </div>

    {{-- My Classes --}}
    <section>
        <h2 class="font-heading text-xl font-bold text-navy mb-4">Kelas yang Diikuti</h2>
        @if($enrollments->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Anda belum terdaftar di kelas mana pun. <a href="{{ route('catalog') }}" class="text-teal font-semibold hover:underline">Jelajahi katalog program →</a>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-5">
                @foreach($enrollments as $enr)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-brandblue/10 text-brandblue">
                                    {{ $enr->program->trainingMethod->name }}
                                </span>
                                <h3 class="font-heading font-bold text-navy text-lg mt-2">{{ $enr->program->title }}</h3>
                                @if($enr->schedule)
                                    <div class="text-xs text-slate-500 mt-1">{{ $enr->schedule->batch_name }} • {{ $enr->schedule->start_at->format('d M Y') }}</div>
                                @endif
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $enr->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-teal/10 text-teal' }}">
                                {{ strtoupper($enr->status) }}
                            </span>
                        </div>

                        <div class="mt-5">
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-500">Progres Belajar</span>
                                <span class="font-bold text-navy">{{ $enr->progress_percent }}%</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-teal transition-all" style="width: {{ $enr->progress_percent }}%"></div>
                            </div>
                        </div>

                        @if($enr->expiration)
                            <div class="mt-3 text-[11px] text-slate-400">Masa akses aktif hingga: <strong class="text-slate-600">{{ $enr->expiration->expires_at->format('d M Y') }}</strong></div>
                        @endif

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                            <a href="{{ route('lms.learn', $enr->program->slug) }}" class="px-4 py-2 rounded-xl bg-teal hover:bg-[#008583] text-white text-xs font-semibold transition">
                                Buka Ruang Belajar LMS →
                            </a>
                            @if($enr->ticket)
                                <a href="{{ route('ticket.show', $enr->ticket->ticket_code) }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:border-navy text-navy text-xs font-semibold transition">
                                    Tiket QR
                                </a>
                            @endif
                            @if($enr->certificate && $enr->certificate->status === 'approved')
                                <a href="{{ route('certificate.show', $enr->certificate->certificate_number) }}" class="px-4 py-2 rounded-xl bg-brandblue text-white text-xs font-semibold transition">
                                    Sertifikat
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Transactions --}}
    <section>
        <h2 class="font-heading text-xl font-bold text-navy mb-4">Riwayat Transaksi &amp; Invoice</h2>
        <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Order</th>
                        <th class="px-5 py-3">Program</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-navy">{{ $order->order_number }}</td>
                            <td class="px-5 py-3.5">{{ $order->items->first()?->program?->title ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-semibold">{{ $order->formatted_total }}</td>
                            <td class="px-5 py-3.5">
                                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full
                                    {{ $order->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'awaiting_verification' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($order->invoice)
                                    <a href="{{ route('invoice.show', $order->invoice->id) }}" class="text-xs font-semibold text-brandblue hover:text-teal">Lihat Invoice</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-400">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
