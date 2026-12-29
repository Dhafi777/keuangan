<?php

namespace Database\Seeders;

use App\Models\AccountOpeningBalance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountOpeningBalanceSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Ambil seluruh entri Saldo Awal lama (termasuk yang sedang soft-deleted)
            $openingEntries = DB::table('journal_entries')
                ->where('entry_type', 'opening')
                ->get();

            foreach ($openingEntries as $entry) {
                $lines = DB::table('journal_entry_lines')
                    ->where('journal_entry_id', $entry->id)
                    ->get();

                foreach ($lines as $line) {
                    $debit  = (float) $line->debit;
                    $credit = (float) $line->credit;

                    if ($debit <= 0 && $credit <= 0) {
                        continue;
                    }

                    AccountOpeningBalance::updateOrCreate(
                        [
                            'account_id'  => $line->account_id,
                            'period_date' => $entry->transaction_date,
                        ],
                        [
                            'position' => $debit > 0 ? 'debit' : 'credit',
                            'amount'   => $debit > 0 ? $debit : $credit,
                        ]
                    );
                }

                // Hapus permanen entri opening lama dari journal_entries
                // (baris journal_entry_lines ikut terhapus otomatis oleh cascadeOnDelete)
                DB::table('journal_entries')->where('id', $entry->id)->delete();
            }
        });
    }
}