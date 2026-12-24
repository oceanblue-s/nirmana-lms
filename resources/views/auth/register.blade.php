@extends('layouts.app')
@section('title', 'Daftar Peserta — Nirmana Creative Academy')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <div class="text-center mb-6">
            <x-brand-logo size="md" />
            <h1 class="font-heading text-xl font-bold text-navy mt-4">Buat Akun Peserta</h1>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">No. WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">Daftar Sekarang</button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-teal hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
