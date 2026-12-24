@extends('layouts.app')
@section('title', 'Profil Trainer — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Praktisi &amp; Mentor</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Profil Trainer Nirmana</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-3 gap-6">
    @foreach($trainers as $tp)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-navy via-brandblue to-teal text-white font-heading font-bold text-xl flex items-center justify-center">
                    {{ $tp->user->initials() }}
                </div>
                <div>
                    <h2 class="font-heading font-bold text-navy text-lg">{{ $tp->user->name }}</h2>
                    <p class="text-xs text-teal font-semibold">{{ $tp->headline }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $tp->experience_years }} tahun pengalaman</p>
                </div>
            </div>
            <p class="mt-4 text-sm text-slate-600 leading-relaxed">{{ $tp->bio }}</p>
            <div class="mt-4 pt-4 border-t border-slate-100 text-xs">
                <span class="font-semibold text-navy">Spesialisasi:</span> <span class="text-slate-600">{{ $tp->specialization }}</span>
            </div>
        </div>
    @endforeach
</div>
@endsection
