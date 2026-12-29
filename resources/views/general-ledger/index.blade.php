@extends('layouts.app')

@section('title', 'Buku Besar')
@section('breadcrumb', 'Beranda / Akuntansi / Buku Besar')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Buku Besar</h1>
        <p class="text-xs text-slate-500 mt-0.5">Menampilkan seluruh jurnal aktif, termasuk Saldo Awal.</p>
        <a href="{{ route('jurnal-umum.index') }}"
           class="px-3.5 py-2 text-sm font-medium rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
            Kembali ke Jurnal Umum
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('buku-besar.index') }}"
          class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-5 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[240px]">
            <label class="block text-xs font-semibold text-slate-500 mb-1">Pilih Akun</label>
            <select name="account_id"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-blue-500">
                <option value="">-- Semua Akun Aktif --</option>
                @foreach ($accounts as $acc)
                    <option value="{{ $acc->id }}" @selected($accountId === $acc->id)>
                        {{ $acc->code }} - {{ $acc->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}"
                   class="px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}"
                   class="px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500">
        </div>

        <button type="submit"
                class="px-4 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700">
            Tampilkan
        </button>
    </form>

    {{-- Daftar Card Per Akun --}}
    <div class="space-y-5">
        @forelse ($ledgers as $ledger)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                {{-- Header Akun ala Excel BUKU BESAR --}}
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">
                        Nama Akun : {{ $ledger['account']->name }}
                    </h2>
                    <span class="text-xs font-mono font-semibold px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700">
                        No. Akun : {{ $ledger['account']->code }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white text-slate-500 text-xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2.5 text-left" rowspan="2">Tanggal</th>
                                <th class="px-4 py-2.5 text-left" rowspan="2">No. Jurnal</th>
                                <th class="px-4 py-2.5 text-left" rowspan="2">Keterangan</th>
                                <th class="px-4 py-2.5 text-center" rowspan="2">Ref.</th>
                                <th class="px-4 py-2.5 text-right" rowspan="2">Debit</th>
                                <th class="px-4 py-2.5 text-right" rowspan="2">Kredit</th>
                                <th class="px-4 py-2 text-center border-l border-slate-200" colspan="2">Saldo</th>
                            </tr>
                            <tr class="border-t border-slate-100">
                                <th class="px-4 py-1.5 text-right border-l border-slate-200">Debit</th>
                                <th class="px-4 py-1.5 text-right">Kredit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            {{-- Baris Saldo Awal --}}
                            <tr class="bg-blue-50/30 font-medium text-slate-700">
                                <td class="px-4 py-2.5 whitespace-nowrap">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                        @if ($ledger['opening_debit'] > 0 || $ledger['opening_credit'] > 0)
                                        <a href="{{ route('jurnal-umum.index', ['status' => 'semua', 'end_date' => $startDate]) }}"
                                        class="text-xs font-medium text-amber-700 hover:underline">
                                            Lihat Sumber
                                        </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                <td class="px-4 py-2.5">SALDO AWAL</td>
                                <td class="px-4 py-2.5 text-center font-mono text-xs">{{ $ledger['account']->code }}</td>
                                <td class="px-4 py-2.5 text-right">-</td>
                                <td class="px-4 py-2.5 text-right">-</td>
                                <td class="px-4 py-2.5 text-right tabular-nums border-l border-slate-200">
                                    {{ $ledger['opening_debit'] > 0 ? number_format($ledger['opening_debit'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-right tabular-nums">
                                    {{ $ledger['opening_credit'] > 0 ? number_format($ledger['opening_credit'], 0, ',', '.') : '-' }}
                                </td>
                            </tr>

                            {{-- Mutasi --}}
                            @foreach ($ledger['rows'] as $row)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-2.5 whitespace-nowrap text-slate-600">
                                        {{ \Carbon\Carbon::parse($row['date'])->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <a href="{{ route('jurnal-umum.show', $row['entry_id']) }}"
                                           class="text-blue-600 hover:underline font-medium">
                                            {{ $row['entry_number'] }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-2.5 text-slate-800">{{ $row['description'] }}</td>
                                    <td class="px-4 py-2.5 text-center font-mono text-xs text-slate-500">{{ $row['ref_code'] }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums">
                                        {{ $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right tabular-nums">
                                        {{ $row['credit'] > 0 ? number_format($row['credit'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right tabular-nums border-l border-slate-200">
                                        {{ $row['saldo_debit'] > 0 ? number_format($row['saldo_debit'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right tabular-nums">
                                        {{ $row['saldo_kredit'] > 0 ? number_format($row['saldo_kredit'], 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 border-t border-slate-200 font-bold text-slate-900">
                            <tr>
                                <td colspan="6" class="px-4 py-2.5">SALDO AKHIR</td>
                                <td class="px-4 py-2.5 text-right tabular-nums border-l border-slate-200">
                                    {{ $ledger['ending_debit'] > 0 ? number_format($ledger['ending_debit'], 0, ',', '.') : '0' }}
                                </td>
                                <td class="px-4 py-2.5 text-right tabular-nums">
                                    {{ $ledger['ending_credit'] > 0 ? number_format($ledger['ending_credit'], 0, ',', '.') : '0' }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-400">
                Tidak ada saldo atau mutasi akun pada periode ini.
            </div>
        @endforelse
    </div>
@endsection