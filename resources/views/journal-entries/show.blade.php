@extends('layouts.app')

@section('title', $journalEntry->entry_number)
@section('breadcrumb', 'Beranda / Akuntansi / Jurnal Umum / Detail')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $journalEntry->entry_number }}</h1>
            <p class="text-sm text-slate-500">
                Tanggal: {{ $journalEntry->transaction_date->format('d/m/Y') }}
                @if ($journalEntry->reference_note)
                    · Ref. Eksternal: {{ $journalEntry->reference_note }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('jurnal-umum.index') }}"
               class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                Kembali
            </a>
            <a href="{{ route('jurnal-umum.edit', $journalEntry) }}"
               class="px-3.5 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Edit
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-400">Keterangan Umum</p>
            <p class="text-base text-slate-900 mt-0.5">{{ $journalEntry->description }}</p>
        </div>

        <div class="border border-slate-200 rounded-lg overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Ref.</th>
                        <th class="px-4 py-2.5 text-left">Nama Akun</th>
                        <th class="px-4 py-2.5 text-left">Catatan Baris</th>
                        <th class="px-4 py-2.5 text-right">Debit</th>
                        <th class="px-4 py-2.5 text-right">Kredit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($journalEntry->lines as $line)
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-xs text-slate-600">{{ $line->account->code }}</td>
                            <td class="px-4 py-2.5 font-medium text-slate-800">{{ $line->account->name }}</td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $line->line_description ?: '-' }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">
                                {{ (float) $line->debit > 0 ? number_format((float) $line->debit, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-2.5 text-right tabular-nums">
                                {{ (float) $line->credit > 0 ? number_format((float) $line->credit, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200 font-semibold">
                    <tr>
                        <td colspan="3" class="px-4 py-2.5">Total</td>
                        <td class="px-4 py-2.5 text-right tabular-nums">
                            {{ number_format((float) $journalEntry->lines->sum('debit'), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2.5 text-right tabular-nums">
                            {{ number_format((float) $journalEntry->lines->sum('credit'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Bukti Transaksi</p>
            @if ($journalEntry->attachment_path)
                <a href="{{ asset('storage/' . $journalEntry->attachment_path) }}" target="_blank"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">
                    Buka / Unduh Bukti Transaksi
                </a>
            @else
                <p class="text-sm text-slate-400">Tidak ada bukti transaksi yang diunggah.</p>
            @endif
        </div>
    </div>
@endsection