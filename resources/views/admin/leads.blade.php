@extends('layouts.admin')
@section('header', 'Leads IHT & Group Booking Corporate')

@section('content')
<div class="space-y-8">
    {{-- IHT Leads --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-navy mb-4">Pipeline Leads In-House Training (IHT)</h2>
        <div class="space-y-4">
            @foreach($leads as $lead)
                <div class="p-4 rounded-xl border border-slate-200 bg-offwhite">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-brandblue">{{ $lead->lead_code }}</span>
                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full bg-navy text-white">{{ $lead->status }}</span>
                            </div>
                            <h3 class="font-heading font-bold text-navy mt-1">{{ $lead->company_name }} — {{ $lead->topic }}</h3>
                            <div class="text-xs text-slate-500 mt-1">PIC: {{ $lead->pic_name }} ({{ $lead->phone }} / {{ $lead->email }}) • {{ $lead->participant_count }} peserta • {{ $lead->location }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.leads.update', $lead->id) }}" class="mt-3 pt-3 border-t border-slate-200 grid sm:grid-cols-12 gap-2 text-xs">
                        @csrf
                        <select name="status" class="sm:col-span-2 rounded-lg border border-slate-200 px-2.5 py-2 bg-white">
                            @foreach(['new', 'follow_up', 'proposal', 'negotiation', 'deal', 'lost'] as $st)
                                <option value="{{ $st }}" @selected($lead->status === $st)>{{ strtoupper($st) }}</option>
                            @endforeach
                        </select>
                        <select name="channel" class="sm:col-span-2 rounded-lg border border-slate-200 px-2.5 py-2 bg-white">
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="phone">Telepon</option>
                            <option value="meeting">Meeting</option>
                        </select>
                        <input type="text" name="summary" required placeholder="Catatan follow-up terbaru..." class="sm:col-span-6 rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <button type="submit" class="sm:col-span-2 rounded-lg bg-teal text-white font-semibold py-2">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Corporate Group Bookings --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200 font-heading font-bold text-navy">Group Booking Corporate</div>
        <table class="w-full text-sm text-left">
            <thead class="bg-offwhite text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Perusahaan</th>
                    <th class="px-5 py-3">Program</th>
                    <th class="px-5 py-3">Peserta</th>
                    <th class="px-5 py-3">Estimasi</th>
                    <th class="px-5 py-3 text-right">Quotation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bookings as $b)
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-navy">{{ $b->booking_code }}</td>
                        <td class="px-5 py-3.5 text-xs font-medium">{{ $b->company->name }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $b->program->title }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $b->participant_count }} orang</td>
                        <td class="px-5 py-3.5 text-xs font-semibold">Rp {{ number_format($b->estimated_total, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            @if($b->quotation)
                                <a href="{{ route('quotation.show', $b->quotation->id) }}" target="_blank" class="text-xs font-semibold text-teal hover:underline">{{ $b->quotation->quotation_number }}</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
