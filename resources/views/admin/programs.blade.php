@extends('layouts.admin')
@section('header', 'Program & Jadwal')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Program</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Modul</th>
                    <th class="px-4 py-3">Jadwal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($programs as $p)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('program.detail', $p->slug) }}" target="_blank" class="font-semibold text-navy hover:text-teal">{{ $p->title }}</a>
                            <div class="text-xs text-slate-400">{{ $p->category->name }} • {{ $p->level }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $p->trainingMethod->name }}</td>
                        <td class="px-4 py-3 font-semibold text-xs">{{ $p->formatted_price }}</td>
                        <td class="px-4 py-3 text-xs">{{ $p->modules->count() }} modul</td>
                        <td class="px-4 py-3 text-xs">{{ $p->schedules->count() }} batch</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-navy mb-4">Tambah Program Baru</h2>
        <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-3 text-sm">
            @csrf
            <input type="text" name="title" required placeholder="Judul Program" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
            <select name="category_id" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="training_method_id" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                @foreach($methods as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                @endforeach
            </select>
            <select name="trainer_id" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                @foreach($trainers as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <select name="level" class="rounded-xl border border-slate-200 px-3 py-2 text-xs">
                    <option>Pemula</option>
                    <option>Menengah</option>
                    <option>Lanjutan</option>
                </select>
                <input type="number" name="duration_hours" value="8" min="1" required placeholder="Jam" class="rounded-xl border border-slate-200 px-3 py-2 text-xs">
            </div>
            <input type="number" name="price" value="490000" min="0" required placeholder="Harga (IDR)" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
            <textarea name="summary" rows="3" required placeholder="Ringkasan program..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs"></textarea>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-teal hover:bg-[#008583] text-white font-semibold text-xs transition">Simpan Program</button>
        </form>
    </div>
</div>
@endsection
