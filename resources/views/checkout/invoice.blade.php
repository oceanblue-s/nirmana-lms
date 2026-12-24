@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <x-brand-logo size="md" />
                <div class="text-xs text-slate-500 mt-2">Platform Pelatihan B2C &amp; Corporate Training</div>
            </div>
            <div class="text-right">
                <div class="text-xs uppercase tracking-widest text-slate-400 font-bold">Invoice</div>
                <div class="font-mono font-bold text-navy text-lg">{{ $invoice->invoice_number }}</div>
                <span class="inline-block mt-1 text-xs font-bold px-3 py-0.5 rounded-full {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                    {{ strtoupper($invoice->status) }}
                </span>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 py-6 text-sm">
            <div>
                <div class="text-xs text-slate-400 uppercase font-semibold">Ditagihkan Kepada</div>
                <div class="font-semibold text-navy mt-1">{{ $invoice->company?->name ?? $invoice->order->user->name }}</div>
                <div class="text-xs text-slate-500">{{ $invoice->company?->pic_email ?? $invoice->order->user->email }}</div>
            </div>
            <div class="sm:text-right">
                <div class="text-xs text-slate-400 uppercase font-semibold">Tanggal Terbit / Jatuh Tempo</div>
                <div class="text-xs text-navy font-medium mt-1">{{ $invoice->issued_date->format('d M Y') }} / {{ $invoice->due_date->format('d M Y') }}</div>
                <div class="text-xs text-slate-500 mt-1">No. Order: {{ $invoice->order->order_number }}</div>
            </div>
        </div>

        <table class="w-full text-sm border-t border-b border-slate-200">
            <thead class="text-xs uppercase text-slate-500 bg-offwhite">
                <tr>
                    <th class="py-3 px-3 text-left">Program</th>
                    <th class="py-3 px-3 text-center">Qty</th>
                    <th class="py-3 px-3 text-right">Harga</th>
                    <th class="py-3 px-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($invoice->order->items as $item)
                    <tr>
                        <td class="py-3 px-3 font-medium text-navy">{{ $item->program->title }}</td>
                        <td class="py-3 px-3 text-center">{{ $item->quantity }}</td>
                        <td class="py-3 px-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-3 text-right font-semibold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-end">
            <div class="w-64 space-y-2 text-sm">
                <div class="flex justify-between font-heading font-bold text-navy text-lg">
                    <span>Total</span>
                    <span>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="no-print mt-8 pt-6 border-t border-slate-100 flex justify-between">
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-brandblue hover:text-teal">← Ke Dashboard</a>
            <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-teal text-white text-xs font-semibold hover:bg-[#008583] transition">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
@endsection
