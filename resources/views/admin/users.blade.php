@extends('layouts.admin')
@section('header', 'Pengguna & Peran (RBAC)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Peran</th>
                <th class="px-5 py-3">Perusahaan</th>
                <th class="px-5 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-navy text-xs">{{ $u->name }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">{{ $u->email }}</td>
                    <td class="px-5 py-3.5">
                        @foreach($u->roles as $role)
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-brandblue/10 text-brandblue mr-1">{{ $role->label }}</span>
                        @endforeach
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-500">{{ $u->company?->name ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-xs">
                        <span class="text-emerald-700 font-semibold">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
