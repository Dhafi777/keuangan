@php
    $isEdit = isset($journalEntry);

    $accountOptions = $accounts->map(fn ($a) => [
        'id'   => (string) $a->id,
        'code' => $a->code,
        'name' => $a->name,
    ])->values();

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
@endphp

<div
    x-data="{
        accounts: @js($accountOptions),
        lines: @js($initialLines),
        addLine() {
            this.lines.push({ account_id: '', line_description: '', debit: '', credit: '' });
        },
        removeLine(index) {
            if (this.lines.length > 2) this.lines.splice(index, 1);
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
        formatRupiah(val) {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(val || 0);
        }
    }"
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6"
>
    {{-- Jenis Jurnal (Hanya muncul saat Tambah Baru agar tipe data lama tidak berubah tanpa sengaja) --}}
    @if (!$isEdit)
        @php
            $selectedType = old('entry_type', request('type', 'regular'));
        @endphp
        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex flex-wrap items-center gap-4">
            <span class="text-xs font-semibold text-slate-600">Jenis Jurnal :</span>

            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="radio" name="entry_type" value="regular"
                       @checked($selectedType === 'regular')
                       class="text-blue-600 focus:ring-blue-500">
                <span class="font-medium text-slate-800">Jurnal Harian</span>
                <span class="text-xs text-slate-400">(JU/...)</span>
            </label>

            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="radio" name="entry_type" value="opening"
                       @checked($selectedType === 'opening')
                       class="text-amber-600 focus:ring-amber-500">
                <span class="font-medium text-amber-800">Saldo Awal</span>
                <span class="text-xs text-amber-600">(SA/...)</span>
            </label>
        </div>
    @endif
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
    <div class="border border-slate-200 rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2.5 text-left min-w-[260px]">Nama Akun *</th>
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
                        <td class="px-3 py-2">
                            <select
                                :name="`lines[${index}][account_id]`"
                                x-model="line.account_id"
                                required
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-blue-500"
                            >
                                <option value="">-- Pilih Akun --</option>
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                                @endforeach
                            </select>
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
            :disabled="!isBalanced"
            class="px-5 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed transition"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jurnal' }}
        </button>
    </div>
</div>