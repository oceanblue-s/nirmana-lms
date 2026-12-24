@extends('layouts.app')
@section('title', 'Blog & Artikel — Nirmana Creative Academy')

@section('content')
<div class="bg-navy text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#66e0de]">Insight &amp; Edukasi</span>
        <h1 class="font-heading text-3xl font-bold mt-1">Blog Nirmana Creative Academy</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-2 gap-6">
    @foreach($posts as $post)
        <article class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm hover:border-teal transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-teal">{{ $post->category }}</span>
            <h2 class="font-heading text-xl font-bold text-navy mt-2">
                <a href="{{ route('post.detail', $post->slug) }}" class="hover:text-teal transition">{{ $post->title }}</a>
            </h2>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $post->excerpt }}</p>
            <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
                <span>{{ $post->author?->name }} • {{ $post->published_at?->format('d M Y') }}</span>
                <a href="{{ route('post.detail', $post->slug) }}" class="font-semibold text-brandblue hover:text-teal">Baca →</a>
            </div>
        </article>
    @endforeach
</div>
@endsection
