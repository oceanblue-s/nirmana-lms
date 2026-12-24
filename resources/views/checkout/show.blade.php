@extends('layouts.app')
@section('title', 'Checkout — ' . $schedule->program->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-heading text-2xl font-bold text-navy mb-6">Checkout Pendaftaran Program</h1>

    <div class="grid md:grid-cols-12 gap-6">
        <div class="md:col-span-7">
            <form method="POST" action="{{ route('checkout.store', $schedule->id) }}" x-data="{ method: 'manual_transfer' }" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
                @csrf
                <h2 class="font-heading font-semibold text-navy">Pilih Metode Pembayaran</h2>

                <div class="space-y-3">
                    <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition" :class="method === 'manual_transfer' ? 'border-teal bg-teal/5' : 'border-slate-200'">
                        <input type="radio" name="payment_method" value="manual_transfer" x-model="method" class="mt-1 text-teal">
                        <div>
                            <div class="font-semibold text-sm text-navy">Transfer Bank Manual</div>
                            <div class="text-xs text-slate-500 mt-0.5">BCA / Mandiri — diverifikasi oleh tim Finance (aktif otomatis setelah verifikasi).</div>
                        </div>
                    </label>
                    <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition" :class="method === 'midtrans' ? 'border-teal bg-teal/5' : 'border-slate-200'">
                        <input type="radio" name="payment_method" value="midtrans" x-model="method" class="mt-1 text-teal">
                        <div>
                            <div class="font-semibold text-sm text-navy">Payment Gateway — Midtrans (Simulasi Sandbox)</div>
                            <div class="text-xs text-slate-500 mt-0.5">Konfirmasi instan untuk uji coba alur end-to-end (merchant production siap dihubungkan).</div>
                        </div>
                    </label>
                </div>

                <div x-show="method === 'manual_transfer'" class="space-y-3 p-4 rounded-xl bg-offwhite border border-slate-200 text-sm">
                    <div class="text-xs font-semibold text-navy">Rekening Tujuan: BCA 800-123-4567 a/n Nirmana Creative Academy</div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="text" name="bank_name" placeholder="Bank Pengirim (mis. BCA)" class="rounded-lg border border-slate-200 px-3 py-2 text-xs bg-white">
                        <input type="text" name="account_name" placeholder="Nama Pemilik Rekening" value="{{ auth()->user()->name }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs bg-white">
                    </div>
                    <input type="text" name="reference_number" placeholder="Nomor Referensi / Catatan Transfer" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs bg-white">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition shadow-sm">
                    Konfirmasi Pesanan &amp; Terbitkan Invoice
                </button>
            </form>
        </div>

        <div class="md:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="text-xs uppercase font-bold text-teal tracking-wider">Ringkasan Pesanan</div>
                <h3 class="font-heading font-bold text-navy text-lg mt-2">{{ $schedule->program->title }}</h3>
                <div class="text-xs text-slate-500 mt-1">{{ $schedule->batch_name }}</div>
                <div class="text-xs text-slate-500">{{ $schedule->start_at->format('d M Y, H:i') }} WIB • {{ $schedule->program->trainingMethod->name }}</div>

                <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Biaya Program</span><span>Rp {{ number_format($schedule->effective_price, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Pajak / Admin</span><span>Rp 0</span></div>
                    <div class="flex justify-between font-heading font-bold text-navy text-base pt-2 border-t border-slate-100">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($schedule->effective_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
