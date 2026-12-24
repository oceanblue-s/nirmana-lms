@extends('layouts.app')
@section('title', $post->title . ' — Blog Nirmana')

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('blog') }}" class="text-xs font-semibold text-brandblue hover:text-teal">← Kembali ke Blog</a>
    <div class="mt-4 text-xs font-semibold uppercase tracking-wider text-teal">{{ $post->category }}</div>
    <h1 class="font-heading text-3xl sm:text-4xl font-bold text-navy mt-2 leading-tight">{{ $post->title }}</h1>
    <div class="mt-3 text-sm text-slate-500">{{ $post->author?->name }} • {{ $post->published_at?->format('d M Y') }}</div>
    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-7 sm:p-10 text-slate-700 leading-relaxed whitespace-pre-line shadow-sm">
        {{ $post->content }}
    </div>
</article>
@endsection
