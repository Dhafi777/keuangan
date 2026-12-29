@extends('layouts.app')

@section('title', 'Jurnal Umum')
@section('breadcrumb', 'Beranda / Akuntansi / Jurnal Umum')

@section('content')
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Jurnal Umum</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('buku-besar.index') }}"
               class="px-3.5 py-2 text-sm font-medium rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition">
                Buku Besar
            </a>
            <a href="{{ route('jurnal-umum.create', $status === 'saldo_awal' ? ['type' => 'opening'] : []) }}"
            class="px-4 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                {{ $status === 'saldo_awal' ? '+ Tambah Saldo Awal' : '+ Tambah' }}
            </a>
        </div>
    </div>

    {{-- Card Utama --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Toolbar Filter --}}
        <form method="GET" action="{{ route('jurnal-umum.index') }}"
              class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="flex flex-wrap items-center gap-2">
                <input
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                    class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                >
                <span class="text-slate-400 text-sm">s/d</span>
                <input
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                    class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                >
            </div>

            <div class="flex items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nomor / keterangan..."
                    class="px-3 py-1.5 text-sm w-60 rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                >
                <button type="submit"
                        class="px-3.5 py-1.5 text-sm font-medium rounded-lg bg-slate-800 text-white hover:bg-slate-700">
                    Filter
                </button>
            </div>
        </form>

        {{-- Tabs Status + Counter --}}
        @php
            $tabs = [
                'semua'       => 'Semua',
                'harian'      => 'Jurnal Harian',
                'ada_bukti'   => 'Ada Bukti',
                'tanpa_bukti' => 'Tanpa Bukti',
                'saldo_awal'  => 'Saldo Awal',
                'terhapus'    => 'Terhapus',
            ];
            $hasFilter = request()->filled('q') || request()->filled('start_date') || request()->filled('end_date');
        @endphp
        <div class="px-4 border-b border-slate-200 flex items-center gap-5 text-sm overflow-x-auto">
            @foreach ($tabs as $key => $label)
                @php
                    $count = $tabCounts[$key] ?? 0;
                    $isActive = $status === $key;
                    $badgeClass = $isActive
                        ? 'bg-blue-100 text-blue-700'
                        : ($key === 'terhapus' && $count > 0
                            ? 'bg-rose-100 text-rose-700'
                            : 'bg-slate-100 text-slate-600');
                @endphp
                <a href="{{ route('jurnal-umum.index', array_merge(request()->except('page'), ['status' => $key])) }}"
                   class="py-3 border-b-2 whitespace-nowrap font-medium inline-flex items-center gap-1.5 transition {{ $isActive ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    <span>{{ $label }}</span>
                    <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full tabular-nums {{ $badgeClass }}">
                        {{ $count }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Nomor</th>
                        <th class="px-4 py-3 text-left">Keterangan</th>
                        <th class="px-4 py-3 text-left">Akun (Ref.)</th>
                        <th class="px-4 py-3 text-right">Debit</th>
                        <th class="px-4 py-3 text-right">Kredit</th>
                        <th class="px-4 py-3 text-center">Bukti</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($entries as $entry)
                        @php
                            $isOpening = $entry->entry_type === 'opening';
                            $refCodes = $entry->lines->pluck('account.code')->unique()->implode(', ');
                        @endphp
                        <tr class="transition {{ $isOpening ? 'bg-amber-50/40 hover:bg-amber-50/70' : 'hover:bg-slate-50/70' }}">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $entry->transaction_date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium">
                                <div class="flex items-center gap-2">
                                    @if ($status === 'terhapus')
                                        <span class="text-slate-500">{{ $entry->entry_number }}</span>
                                    @else
                                        <a href="{{ route('jurnal-umum.show', $entry) }}" class="text-blue-600 hover:underline">
                                            {{ $entry->entry_number }}
                                        </a>
                                    @endif

                                    @if ($isOpening)
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                            Saldo Awal
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-800 max-w-xs truncate" title="{{ $entry->description }}">
                                {{ $entry->description }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 max-w-[180px] truncate" title="{{ $refCodes }}">
                                {{ $refCodes }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap font-medium text-slate-800">
                                {{ number_format((float) $entry->total_debit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap font-medium text-slate-800">
                                {{ number_format((float) $entry->total_credit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if ($entry->attachment_path)
                                    <a href="{{ asset('storage/' . $entry->attachment_path) }}" target="_blank"
                                       class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 hover:underline">
                                        Ada
                                    </a>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                        Kosong
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                               @if ($status === 'terhapus')
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('jurnal-umum.restore', $entry->id) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                                Pulihkan
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('jurnal-umum.force-delete', $entry->id) }}"
                                            onsubmit="return confirm('PERINGATAN: Jurnal {{ $entry->entry_number }} dan file buktinya akan dihapus PERMANEN dari database dan tidak bisa dipulihkan lagi. Lanjutkan?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-md text-xs font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Hapus Permanen
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('jurnal-umum.edit', $entry) }}"
                                           class="text-xs font-medium text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('jurnal-umum.destroy', $entry) }}"
                                              onsubmit="return confirm('Pindahkan {{ $isOpening ? 'Saldo Awal' : 'jurnal' }} {{ $entry->entry_number }} ke tab Terhapus?')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500 space-y-2">
                                @if ($hasFilter)
                                    <p>Tidak ada data jurnal yang cocok dengan filter saat ini.</p>
                                    <a href="{{ route('jurnal-umum.index', ['status' => $status]) }}"
                                       class="inline-flex px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                                        Reset Filter
                                    </a>
                                @elseif ($status === 'semua' && $tabCounts['terhapus'] > 0)
                                    <p>Tidak ada jurnal aktif. Terdapat <strong>{{ $tabCounts['terhapus'] }}</strong> data di tab Terhapus.</p>
                                    <a href="{{ route('jurnal-umum.index', ['status' => 'terhapus']) }}"
                                       class="inline-flex px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100">
                                        Buka Tab Terhapus
                                    </a>
                                @else
                                    <p class="text-slate-400">Belum ada data jurnal pada tab ini.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @php
                    $hasRegular = ((float) ($regularTotals->debit ?? 0) > 0) || ((float) ($regularTotals->credit ?? 0) > 0);
                    $hasOpening = ((float) ($openingTotals->debit ?? 0) > 0) || ((float) ($openingTotals->credit ?? 0) > 0);
                @endphp
                <tfoot class="bg-slate-50 border-t border-slate-200 text-slate-900">
                    @if ($status === 'semua' && $hasOpening && $hasRegular)
                        <tr class="text-xs text-slate-600">
                            <td colspan="4" class="px-4 pt-2.5 pb-1 font-medium">Total Jurnal Harian</td>
                            <td class="px-4 pt-2.5 pb-1 text-right tabular-nums">
                                {{ number_format((float) $regularTotals->debit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 pt-2.5 pb-1 text-right tabular-nums">
                                {{ number_format((float) $regularTotals->credit, 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                        <tr class="text-xs text-amber-800">
                            <td colspan="4" class="px-4 py-1 font-medium">Total Saldo Awal</td>
                            <td class="px-4 py-1 text-right tabular-nums">
                                {{ number_format((float) $openingTotals->debit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-1 text-right tabular-nums">
                                {{ number_format((float) $openingTotals->credit, 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                        <tr class="font-semibold border-t border-slate-200">
                            <td colspan="4" class="px-4 py-2.5">Total Keseluruhan (Harian + Saldo Awal)</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">
                                {{ number_format((float) $totals->debit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-2.5 text-right tabular-nums">
                                {{ number_format((float) $totals->credit, 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    @else
                        <tr class="font-semibold">
                            <td colspan="4" class="px-4 py-3">
                                {{ $status === 'semua' && $hasOpening ? 'Total Saldo Awal' : 'Total (sesuai filter)' }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ number_format((float) $totals->debit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ number_format((float) $totals->credit, 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>

        {{-- Paginasi --}}
        <div class="p-4 border-t border-slate-100">
            {{ $entries->links() }}
        </div>
    </div>
@endsection