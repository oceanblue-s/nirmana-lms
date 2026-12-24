@extends('layouts.app')
@section('title', 'Masuk — Nirmana Creative Academy')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <div class="text-center mb-6">
            <x-brand-logo size="md" />
            <h1 class="font-heading text-xl font-bold text-navy mt-4">Masuk ke Akun Anda</h1>
            <p class="text-xs text-slate-500 mt-1">Portal Peserta, Trainer, Admin &amp; Finance</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal focus:ring-teal"> Ingat saya
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-sm transition">Masuk</button>
        </form>

        <div class="mt-4">
            <a href="{{ route('auth.google') }}" class="w-full py-2.5 rounded-xl border border-slate-200 hover:bg-offwhite text-slate-700 font-medium text-xs flex items-center justify-center gap-2 transition">
                <span>Masuk dengan Google (OAuth Ready)</span>
            </a>
        </div>

        <p class="mt-5 text-center text-xs text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-teal hover:underline">Daftar Peserta</a>
        </p>

        {{-- Demo accounts helper --}}
        <div class="mt-6 pt-5 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
            <div class="font-semibold text-navy mb-1.5">Akun Demo (password: <code>password123</code>):</div>
            <div>• Peserta: <code>peserta@nirmana.id</code></div>
            <div>• Admin: <code>admin@nirmana.id</code></div>
            <div>• Finance: <code>finance@nirmana.id</code></div>
            <div>• Super Admin: <code>superadmin@nirmana.id</code></div>
        </div>
    </div>
</div>
@endsection
