@extends('layouts.app')

@section('title', 'Buku Besar')
@section('breadcrumb', 'Beranda / Akuntansi / Buku Besar')

@section('content')
    <div
        x-data="{
            modalOpen: false,
            fromCard: false,
            accountId: '',
            accountLabel: '',
            periodDate: @js($startDate),
            position: 'debit',
            amount: '',
            openGlobalModal() {
                this.fromCard = false;
                this.accountId = @js($accountId ? (string) $accountId : '');
                this.accountLabel = '';
                this.periodDate = @js($startDate);
                this.position = 'debit';
                this.amount = '';
                this.modalOpen = true;
            },
            openCardModal(payload) {
                this.fromCard = true;
                this.accountId = String(payload.accountId);
                this.accountLabel = payload.accountLabel;
                this.periodDate = payload.periodDate || @js($startDate);
                this.position = payload.position || 'debit';
                this.amount = payload.amount !== null && payload.amount !== undefined && payload.amount !== '' ? payload.amount : '';
                this.modalOpen = true;
            },
            closeModal() {
                this.modalOpen = false;
            }
        }"
        @keydown.escape.window="closeModal()"
    >
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Buku Besar</h1>
                <p class="text-xs text-slate-500 mt-0.5">Saldo awal diatur manual per akun. Mutasi ditarik otomatis dari Jurnal Umum aktif.</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="openGlobalModal()"
                    class="px-3.5 py-2 text-sm font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition"
                >
                    + Atur Saldo Awal
                </button>
                <a href="{{ route('jurnal-umum.index') }}"
                   class="px-3.5 py-2 text-sm font-medium rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition">
                    Kembali ke Jurnal Umum
                </a>
            </div>
        </div>

        {{-- Indikator Ringkas Total Saldo Awal --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-5 flex flex-wrap items-center justify-between gap-3 text-sm">
            <div class="flex flex-wrap items-center gap-6">
                <div>
                    <span class="block text-xs text-slate-500">Total Saldo Awal (Debit)</span>
                    <span class="font-bold tabular-nums text-slate-900">
                        Rp {{ number_format((float) ($openingSummary['total_debit'] ?? 0), 0, ',', '.') }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Total Saldo Awal (Kredit)</span>
                    <span class="font-bold tabular-nums text-slate-900">
                        Rp {{ number_format((float) ($openingSummary['total_credit'] ?? 0), 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div>
                @if (!empty($openingSummary['is_balanced']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Saldo Awal Balance
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 tabular-nums">
                        Selisih: Rp {{ number_format((float) ($openingSummary['diff'] ?? 0), 0, ',', '.') }}
                    </span>
                @endif
            </div>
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
                @php
                    $acc = $ledger['account'];
                    $manualOpening = $ledger['manual_opening'] ?? null;
                    $modalPayload = [
                        'accountId'    => $acc->id,
                        'accountLabel' => $acc->code . ' - ' . $acc->name,
                        'periodDate'   => $manualOpening ? $manualOpening->period_date->format('Y-m-d') : $startDate,
                        'position'     => $manualOpening ? $manualOpening->position : $acc->normal_balance,
                        'amount'       => $manualOpening ? (float) $manualOpening->amount : '',
                    ];
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    {{-- Header Akun --}}
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-sm font-bold text-slate-900">
                                Nama Akun : {{ $acc->name }}
                            </h2>
                            <span class="text-xs font-mono font-semibold px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700">
                                No. Akun : {{ $acc->code }}
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="openCardModal(@js($modalPayload))"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100 transition"
                        >
                            Atur Saldo Awal
                        </button>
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
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        {{ $manualOpening ? $manualOpening->period_date->format('d/m/Y') : \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        @if ($manualOpening)
                                            <span class="text-xs font-medium text-amber-700">Manual</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5">SALDO AWAL</td>
                                    <td class="px-4 py-2.5 text-center font-mono text-xs">{{ $acc->code }}</td>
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
                <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500 space-y-3">
                    <p>Tidak ada saldo atau mutasi akun pada periode ini.</p>
                    <button
                        type="button"
                        @click="openGlobalModal()"
                        class="inline-flex px-4 py-2 text-sm font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition"
                    >
                        + Atur Saldo Awal Akun
                    </button>
                </div>
            @endforelse
        </div>

        {{-- Modal Form Kecil Atur Saldo Awal --}}
        <div
            x-show="modalOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
            @click.self="closeModal()"
        >
            <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900">Atur Saldo Awal Akun</h3>
                    <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold leading-none">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('buku-besar.opening-balance.store') }}" class="p-5 space-y-4">
                    @csrf

                    {{-- Akun --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Akun *</label>
                        <template x-if="fromCard">
                            <div>
                                <input type="hidden" name="account_id" :value="accountId">
                                <div class="px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 font-medium text-slate-800"
                                     x-text="accountLabel"></div>
                            </div>
                        </template>
                        <template x-if="!fromCard">
                            <select
                                name="account_id"
                                x-model="accountId"
                                required
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-blue-500"
                            >
                                <option value="">-- Pilih Akun --</option>
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </template>
                    </div>

                    {{-- Tanggal Berlaku --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Berlaku Saldo Awal *</label>
                        <input
                            type="date"
                            name="period_date"
                            x-model="periodDate"
                            required
                            class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                        >
                    </div>

                    {{-- Posisi Debit / Kredit --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Posisi Saldo *</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label
                                class="flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium rounded-lg border cursor-pointer transition"
                                :class="position === 'debit' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <input type="radio" name="position" value="debit" x-model="position" class="sr-only">
                                Debit
                            </label>
                            <label
                                class="flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium rounded-lg border cursor-pointer transition"
                                :class="position === 'credit' ? 'border-amber-600 bg-amber-50 text-amber-800' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <input type="radio" name="position" value="credit" x-model="position" class="sr-only">
                                Kredit
                            </label>
                        </div>
                    </div>

                    {{-- Nominal --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal (Rp) *</label>
                        <input
                            type="number"
                            name="amount"
                            x-model="amount"
                            min="0"
                            step="0.01"
                            required
                            placeholder="0"
                            class="w-full px-3 py-2 text-sm text-right tabular-nums rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Isi 0 jika ingin mengosongkan saldo awal pada tanggal tersebut.</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="px-4 py-2 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection