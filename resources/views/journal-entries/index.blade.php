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
            <a href="{{ route('jurnal-umum.create') }}"
               class="px-4 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                + Tambah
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
                <a href="{{ route('jurnal-umum.index', ['status' => $status]) }}"
                   class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabs Status --}}
        @php
            $tabs = [
                'semua'       => 'Semua',
                'ada_bukti'   => 'Ada Bukti',
                'tanpa_bukti' => 'Tanpa Bukti',
                'saldo_awal'  => 'Saldo Awal',
                'terhapus'    => 'Terhapus',
            ];
        @endphp
        <div class="px-4 border-b border-slate-200 flex items-center gap-6 text-sm overflow-x-auto">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('jurnal-umum.index', array_merge(request()->except('page'), ['status' => $key])) }}"
                   class="py-3 border-b-2 whitespace-nowrap font-medium transition {{ $status === $key ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    {{ $label }}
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
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $entry->transaction_date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium">
                                @if ($status === 'terhapus')
                                    <span class="text-slate-500">{{ $entry->entry_number }}</span>
                                @else
                                    <a href="{{ route('jurnal-umum.show', $entry) }}" class="text-blue-600 hover:underline">
                                        {{ $entry->entry_number }}
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-800 max-w-xs truncate">
                                {{ $entry->description }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">
                                {{ $entry->lines->pluck('account.code')->unique()->implode(', ') }}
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
                                    <form method="POST" action="{{ route('jurnal-umum.restore', $entry->id) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-600 text-white hover:bg-emerald-700">
                                            Pulihkan
                                        </button>
                                    </form>
                                @else
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('jurnal-umum.edit', $entry) }}"
                                           class="text-xs font-medium text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('jurnal-umum.destroy', $entry) }}"
                                              onsubmit="return confirm('Pindahkan jurnal {{ $entry->entry_number }} ke tab Terhapus?')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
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
                            <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                Belum ada data jurnal pada tab ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200 font-semibold text-slate-900">
                    <tr>
                        <td colspan="4" class="px-4 py-3">Total (sesuai filter)</td>
                        <td class="px-4 py-3 text-right tabular-nums">
                            {{ number_format((float) ($totals->debit ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">
                            {{ number_format((float) ($totals->credit ?? 0), 0, ',', '.') }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Paginasi --}}
        <div class="p-4 border-t border-slate-100">
            {{ $entries->links() }}
        </div>
    </div>
@endsection