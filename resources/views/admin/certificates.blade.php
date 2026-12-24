@extends('layouts.admin')
@section('header', 'Persetujuan Sertifikat')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-5 py-3">Nomor Sertifikat</th>
                <th class="px-5 py-3">Penerima</th>
                <th class="px-5 py-3">Program</th>
                <th class="px-5 py-3">Nilai</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3 text-right">Aksi Admin</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($certificates as $cert)
                <tr>
                    <td class="px-5 py-3.5 font-mono text-xs font-bold text-navy">{{ $cert->certificate_number }}</td>
                    <td class="px-5 py-3.5 text-xs font-medium">{{ $cert->recipient_name }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $cert->program->title }}</td>
                    <td class="px-5 py-3.5 text-xs font-bold text-teal">{{ $cert->final_score ?? 100 }}/100</td>
                    <td class="px-5 py-3.5">
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $cert->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ strtoupper(str_replace('_', ' ', $cert->status)) }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('certificate.show', $cert->certificate_number) }}" target="_blank" class="text-xs font-semibold text-brandblue hover:underline">Lihat</a>
                        @if($cert->status !== 'approved')
                            <form method="POST" action="{{ route('admin.certificates.approve', $cert->id) }}" class="inline">
                                @csrf
                                <button name="decision" value="approve" class="px-3 py-1 rounded-lg bg-teal text-white text-xs font-semibold">Setujui</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada data sertifikat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
