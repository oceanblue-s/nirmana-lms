@extends('layouts.admin')
@section('header', 'Dashboard Operasional')

@section('content')
{{-- KPI Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs text-slate-500">Pendapatan Terkonfirmasi</div>
        <div class="font-heading text-2xl font-bold text-navy mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs text-slate-500">Pembayaran Menunggu Verifikasi</div>
        <div class="font-heading text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_payments'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs text-slate-500">Sertifikat Menunggu Approval</div>
        <div class="font-heading text-2xl font-bold text-brandblue mt-1">{{ $stats['pending_certs'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs text-slate-500">Leads IHT Aktif</div>
        <div class="font-heading text-2xl font-bold text-teal mt-1">{{ $stats['new_leads'] }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    {{-- Pending Manual Payments --}}
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-heading font-bold text-navy">Verifikasi Pembayaran Manual</h2>
            <a href="{{ route('admin.payments') }}" class="text-xs font-semibold text-teal hover:underline">Lihat Semua →</a>
        </div>
        @forelse($pendingPayments as $pay)
            <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0 text-sm">
                <div>
                    <div class="font-semibold text-navy">{{ $pay->order->order_number }} — {{ $pay->order->user->name }}</div>
                    <div class="text-xs text-slate-500">{{ $pay->bank_name }} • Ref: {{ $pay->reference_number }} • Rp {{ number_format($pay->amount, 0, ',', '.') }}</div>
                </div>
                <form method="POST" action="{{ route('admin.payments.verify', $pay->id) }}" class="flex gap-2">
                    @csrf
                    <button name="decision" value="approve" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Setujui</button>
                    <button name="decision" value="reject" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">Tolak</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-slate-400">Tidak ada pembayaran yang menunggu verifikasi.</p>
        @endforelse
    </div>

    {{-- Activity Logs --}}
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-navy mb-4">Log Aktivitas Terbaru</h2>
        <div class="space-y-3 text-xs">
            @foreach($recentLogs as $log)
                <div class="border-l-2 border-teal pl-3 py-0.5">
                    <div class="font-medium text-slate-700">{{ $log->description }}</div>
                    <div class="text-slate-400 mt-0.5">{{ $log->user?->name ?? 'System' }} • {{ $log->created_at->diffForHumans() }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
