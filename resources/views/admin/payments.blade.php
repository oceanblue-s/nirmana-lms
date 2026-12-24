@extends('layouts.admin')
@section('header', 'Pembayaran & Invoice')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm mb-8">
    <div class="px-6 py-4 border-b border-slate-200 font-heading font-bold text-navy">Antrean &amp; Riwayat Pembayaran</div>
    <table class="w-full text-sm text-left">
        <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-5 py-3">Order</th>
                <th class="px-5 py-3">Peserta</th>
                <th class="px-5 py-3">Metode / Ref</th>
                <th class="px-5 py-3">Nominal</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3 text-right">Aksi Finance</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($payments as $pay)
                <tr>
                    <td class="px-5 py-3.5 font-mono text-xs font-semibold text-navy">{{ $pay->order->order_number }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $pay->order->user->name }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $pay->bank_name }} • {{ $pay->reference_number }}</td>
                    <td class="px-5 py-3.5 font-semibold text-xs">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3.5">
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $pay->status === 'verified' ? 'bg-emerald-100 text-emerald-700' : ($pay->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                            {{ strtoupper($pay->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        @if($pay->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.verify', $pay->id) }}" class="inline-flex gap-1.5">
                                @csrf
                                <button name="decision" value="approve" class="px-3 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">Verifikasi</button>
                                <button name="decision" value="reject" class="px-3 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200">Tolak</button>
                            </form>
                        @elseif($pay->order->invoice)
                            <a href="{{ route('invoice.show', $pay->order->invoice->id) }}" class="text-xs font-semibold text-brandblue hover:text-teal">Invoice</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
