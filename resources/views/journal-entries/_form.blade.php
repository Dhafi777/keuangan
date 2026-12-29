@php
    $isEdit = isset($journalEntry);

    $accountOptions = $accounts->map(fn ($a) => [
        'id'    => (string) $a->id,
        'code'  => $a->code,
        'name'  => $a->name,
        'label' => $a->code . ' - ' . $a->name,
    ])->values();

    $accountLabelMap = $accountOptions->pluck('label', 'id');

    $initialLines = old('lines');
    if (!$initialLines) {
        if ($isEdit) {
            $initialLines = $journalEntry->lines->map(fn ($l) => [
                'account_id'       => (string) $l->account_id,
                'line_description' => $l->line_description ?? '',
                'debit'            => (float) $l->debit > 0 ? (float) $l->debit : '',
                'credit'           => (float) $l->credit > 0 ? (float) $l->credit : '',
            ])->values()->all();
        } else {
            $initialLines = [
                ['account_id' => '', 'line_description' => '', 'debit' => '', 'credit' => ''],
                ['account_id' => '', 'line_description' => '', 'debit' => '', 'credit' => ''],
            ];
        }
    }

    // Siapkan field search & open untuk autocomplete di tiap baris
    $initialLines = collect($initialLines)->map(function ($line) use ($accountLabelMap) {
        $accId = (string) ($line['account_id'] ?? '');
        return [
            'account_id'       => $accId,
            'search'           => $accountLabelMap->get($accId, ''),
            'open'             => false,
            'line_description' => $line['line_description'] ?? '',
            'debit'            => $line['debit'] ?? '',
            'credit'           => $line['credit'] ?? '',
        ];
    })->values()->all();
@endphp

<div
    x-data="{
        accounts: @js($accountOptions),
        lines: @js($initialLines),
        addLine() {
            this.lines.push({
                account_id: '',
                search: '',
                open: false,
                line_description: '',
                debit: '',
                credit: ''
            });
        },
        removeLine(index) {
            if (this.lines.length > 2) this.lines.splice(index, 1);
        },
        filteredAccounts(query) {
            const q = (query || '').trim().toLowerCase();
            if (!q) return this.accounts;
            return this.accounts
                .filter(a => a.code.toLowerCase().includes(q) || a.name.toLowerCase().includes(q));
        },
        selectAccount(line, acc) {
            line.account_id = acc.id;
            line.search = acc.label;
            line.open = false;
        },
        clearAccount(line) {
            line.account_id = '';
            line.search = '';
            line.open = true;
        },
        onSearchInput(line) {
            // Reset ID jika user mengubah teks agar tidak menyimpan akun lama tanpa sengaja
            line.account_id = '';
            line.open = true;
        },
        closeSearch(line) {
            line.open = false;
            // Jika belum ada akun terpilih, biarkan teks kosong agar jelas wajib dipilih
            if (!line.account_id) {
                line.search = '';
            } else {
                const found = this.accounts.find(a => String(a.id) === String(line.account_id));
                line.search = found ? found.label : '';
            }
        },
        accountCode(accountId) {
            const found = this.accounts.find(a => String(a.id) === String(accountId));
            return found ? found.code : '-';
        },
        onDebitInput(line) {
            if (parseFloat(line.debit) > 0) line.credit = '';
        },
        onCreditInput(line) {
            if (parseFloat(line.credit) > 0) line.debit = '';
        },
        get allAccountsSelected() {
            return this.lines.every(l => String(l.account_id || '').trim() !== '');
        },
        get totalDebit() {
            return this.lines.reduce((sum, l) => sum + (parseFloat(l.debit) || 0), 0);
        },
        get totalCredit() {
            return this.lines.reduce((sum, l) => sum + (parseFloat(l.credit) || 0), 0);
        },
        get diff() {
            return Math.round((this.totalDebit - this.totalCredit) * 100) / 100;
        },
        get isBalanced() {
            return this.totalDebit > 0 && this.diff === 0;
        },
        get canSubmit() {
            return this.isBalanced && this.allAccountsSelected;
        },
        formatRupiah(val) {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(val || 0);
        }
    }"
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6"
>
    {{-- Header Form --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Transaksi *</label>
            <input
                type="date"
                name="transaction_date"
                required
                value="{{ old('transaction_date', $isEdit ? $journalEntry->transaction_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
            >
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Umum *</label>
            <input
                type="text"
                name="description"
                required
                value="{{ old('description', $isEdit ? $journalEntry->description : '') }}"
                placeholder="Contoh: Pembayaran BPJS Kesehatan (OM)"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
            >
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Referensi Eksternal (Opsional)</label>
            <input
                type="text"
                name="reference_note"
                value="{{ old('reference_note', $isEdit ? $journalEntry->reference_note : '') }}"
                placeholder="Contoh: INV/001 atau No. Kwitansi"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
            >
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Bukti Transaksi (Opsional — JPG, PNG, PDF maks. 5MB)</label>
            <input
                type="file"
                name="attachment"
                accept=".jpg,.jpeg,.png,.pdf"
                class="w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            >
            @if ($isEdit && $journalEntry->attachment_path)
                <p class="text-xs text-slate-500 mt-1">
                    File saat ini:
                    <a href="{{ asset('storage/' . $journalEntry->attachment_path) }}" target="_blank" class="text-blue-600 hover:underline">
                        Lihat Bukti
                    </a>
                </p>
            @endif
        </div>
    </div>

    {{-- Tabel Baris Akun --}}
    <div class="border border-slate-200 rounded-lg overflow-x-auto md:overflow-visible">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2.5 text-left min-w-[280px]">Nama Akun *</th>
                    <th class="px-3 py-2.5 text-left w-24">Ref.</th>
                    <th class="px-3 py-2.5 text-left min-w-[180px]">Catatan Baris</th>
                    <th class="px-3 py-2.5 text-right w-40">Debit</th>
                    <th class="px-3 py-2.5 text-right w-40">Kredit</th>
                    <th class="px-3 py-2.5 text-center w-14">Hapus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <template x-for="(line, index) in lines" :key="index">
                    <tr>
                        {{-- Search Berpandu / Autocomplete Akun --}}
                        <td class="px-3 py-2 relative" @click.outside="closeSearch(line)">
                            <input
                                type="hidden"
                                :name="`lines[${index}][account_id]`"
                                :value="line.account_id"
                            >

                            <div class="relative">
                                <input
                                    type="text"
                                    x-model="line.search"
                                    @focus="line.open = true"
                                    @input="onSearchInput(line)"
                                    @keydown.escape="closeSearch(line)"
                                    placeholder="Ketik kode atau nama akun (mis. kas)..."
                                    autocomplete="off"
                                    class="w-full px-2.5 py-1.5 pr-8 text-sm rounded-lg border bg-white focus:outline-none focus:border-blue-500"
                                    :class="line.account_id ? 'border-slate-200 text-slate-800' : 'border-amber-300 text-slate-700'"
                                >

                                <button
                                    type="button"
                                    x-show="line.search"
                                    @click="clearAccount(line)"
                                    title="Hapus pilihan akun"
                                    class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 text-xs font-bold"
                                >
                                    &times;
                                </button>
                            </div>

                            {{-- Daftar Rekomendasi --}}
                            <div
                                x-show="line.open"
                                x-cloak
                                class="absolute left-3 right-3 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-56 overflow-y-auto z-50 divide-y divide-slate-100"
                            >
                                <template x-for="acc in filteredAccounts(line.search)" :key="acc.id">
                                    <button
                                        type="button"
                                        @mousedown.prevent="selectAccount(line, acc)"
                                        class="w-full px-3 py-2 text-left text-xs hover:bg-blue-50 transition flex items-center gap-2"
                                        :class="String(line.account_id) === String(acc.id) ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700'"
                                    >
                                        <span class="font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 shrink-0" x-text="acc.code"></span>
                                        <span class="truncate" x-text="acc.name"></span>
                                    </button>
                                </template>

                                <div
                                    x-show="filteredAccounts(line.search).length === 0"
                                    class="px-3 py-2.5 text-xs text-slate-400 italic"
                                >
                                    Akun tidak ditemukan. Coba kata kunci lain.
                                </div>
                            </div>
                        </td>

                        <td class="px-3 py-2">
                            <span class="inline-block px-2 py-1 text-xs font-mono rounded bg-slate-100 text-slate-700"
                                  x-text="accountCode(line.account_id)"></span>
                        </td>
                        <td class="px-3 py-2">
                            <input
                                type="text"
                                :name="`lines[${index}][line_description]`"
                                x-model="line.line_description"
                                placeholder="Mis: (OM) / (Mobil Innova)"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                            >
                        </td>
                        <td class="px-3 py-2">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                :name="`lines[${index}][debit]`"
                                x-model="line.debit"
                                @input="onDebitInput(line)"
                                placeholder="0"
                                class="w-full px-2.5 py-1.5 text-sm text-right tabular-nums rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                            >
                        </td>
                        <td class="px-3 py-2">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                :name="`lines[${index}][credit]`"
                                x-model="line.credit"
                                @input="onCreditInput(line)"
                                placeholder="0"
                                class="w-full px-2.5 py-1.5 text-sm text-right tabular-nums rounded-lg border border-slate-200 focus:outline-none focus:border-blue-500"
                            >
                        </td>
                        <td class="px-3 py-2 text-center">
                            <button
                                type="button"
                                @click="removeLine(index)"
                                :disabled="lines.length <= 2"
                                class="text-xs font-medium text-red-600 disabled:text-slate-300 hover:underline"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <button
            type="button"
            @click="addLine()"
            class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100"
        >
            + Tambah Baris
        </button>

        {{-- Ringkasan Balance Real-time --}}
        <div class="text-sm space-y-1 min-w-[260px]">
            <div class="flex justify-between">
                <span class="text-slate-500">Total Debit</span>
                <span class="font-semibold tabular-nums" x-text="'Rp ' + formatRupiah(totalDebit)"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Total Kredit</span>
                <span class="font-semibold tabular-nums" x-text="'Rp ' + formatRupiah(totalCredit)"></span>
            </div>
            <div class="flex justify-between pt-1 border-t border-slate-200">
                <span class="font-medium text-slate-700">Selisih</span>
                <span
                    class="font-bold tabular-nums"
                    :class="isBalanced ? 'text-emerald-600' : 'text-red-600'"
                    x-text="'Rp ' + formatRupiah(Math.abs(diff)) + (isBalanced ? ' (Balance)' : '')"
                ></span>
            </div>
            <p x-show="isBalanced && !allAccountsSelected" class="text-[11px] text-amber-600 text-right">
                Pilih akun pada semua baris terlebih dahulu.
            </p>
        </div>
    </div>

    {{-- Tombol Submit --}}
    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <a href="{{ route('jurnal-umum.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
            Batal
        </a>
        <button
            type="submit"
            :disabled="!canSubmit"
            class="px-5 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed transition"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jurnal' }}
        </button>
    </div>
</div>