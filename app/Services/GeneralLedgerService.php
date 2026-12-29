<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountOpeningBalance;
use Illuminate\Support\Facades\DB;

class GeneralLedgerService
{
    public function getLedger(?int $accountId, string $startDate, string $endDate): array
    {
        $accounts = Account::postable()
            ->when($accountId, fn ($q) => $q->where('id', $accountId))
            ->orderBy('code')
            ->get();

        $accountIds = $accounts->pluck('id');

        // Ambil saldo awal manual terbaru per akun dengan period_date <= $startDate
        $manualOpenings = AccountOpeningBalance::query()
            ->whereIn('account_id', $accountIds)
            ->whereDate('period_date', '<=', $startDate)
            ->orderByDesc('period_date')
            ->orderByDesc('id')
            ->get()
            ->unique('account_id')
            ->keyBy('account_id');

        // Akumulasi transaksi reguler sebelum $startDate
        $priorRows = DB::table('journal_entry_lines as l')
            ->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereNull('e.deleted_at')
            ->where('e.entry_type', 'regular')
            ->whereIn('l.account_id', $accountIds)
            ->whereDate('e.transaction_date', '<', $startDate)
            ->select('l.account_id', 'e.transaction_date', 'l.debit', 'l.credit')
            ->get()
            ->groupBy('account_id');

        // Mutasi dalam rentang $startDate s/d $endDate
        $mutationRows = DB::table('journal_entry_lines as l')
            ->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereNull('e.deleted_at')
            ->where('e.entry_type', 'regular')
            ->whereIn('l.account_id', $accountIds)
            ->whereDate('e.transaction_date', '>=', $startDate)
            ->whereDate('e.transaction_date', '<=', $endDate)
            ->orderBy('e.transaction_date')
            ->orderBy('e.id')
            ->orderBy('l.id')
            ->select(
                'l.*',
                'e.entry_number',
                'e.transaction_date',
                'e.description as entry_description',
                'e.attachment_path'
            )
            ->get()
            ->groupBy('account_id');

        $ledgers = [];

        foreach ($accounts as $account) {
            $manualOpening = $manualOpenings->get($account->id);
            $priors        = $priorRows->get($account->id, collect());
            $mutations     = $mutationRows->get($account->id, collect());

            $isDebitNormal = $account->normal_balance === 'debit';
            $openingDebit  = 0.0;
            $openingCredit = 0.0;

            if ($manualOpening) {
                if ($manualOpening->position === 'debit') {
                    $openingDebit = (float) $manualOpening->amount;
                } else {
                    $openingCredit = (float) $manualOpening->amount;
                }
            }

            // Tambahkan transaksi reguler sebelum $startDate (mulai sejak tanggal saldo awal jika ada)
            $cutoffDate = $manualOpening ? $manualOpening->period_date->format('Y-m-d') : null;
            foreach ($priors as $p) {
                if ($cutoffDate && $p->transaction_date < $cutoffDate) {
                    continue;
                }
                $openingDebit  += (float) $p->debit;
                $openingCredit += (float) $p->credit;
            }

            $running = $isDebitNormal
                ? ($openingDebit - $openingCredit)
                : ($openingCredit - $openingDebit);

            $openingSplit = $this->splitBalance($running, $isDebitNormal);
            $rows = [];

            foreach ($mutations as $m) {
                $debit  = (float) $m->debit;
                $credit = (float) $m->credit;
                $running += $isDebitNormal ? ($debit - $credit) : ($credit - $debit);
                $bal = $this->splitBalance($running, $isDebitNormal);

                $rows[] = [
                    'date'         => $m->transaction_date,
                    'entry_id'     => $m->journal_entry_id,
                    'entry_number' => $m->entry_number,
                    'description'  => $m->line_description ?: $m->entry_description,
                    'ref_code'     => $account->code,
                    'debit'        => $debit,
                    'credit'       => $credit,
                    'saldo_debit'  => $bal['debit'],
                    'saldo_kredit' => $bal['credit'],
                ];
            }

            $endingSplit = $this->splitBalance($running, $isDebitNormal);

            // Tetap tampilkan akun jika sedang difilter, punya saldo awal, atau punya mutasi
            if (!$accountId && !$manualOpening && $openingSplit['debit'] == 0 && $openingSplit['credit'] == 0 && $mutations->isEmpty()) {
                continue;
            }

            $ledgers[] = [
                'account'        => $account,
                'manual_opening' => $manualOpening,
                'opening_debit'  => $openingSplit['debit'],
                'opening_credit' => $openingSplit['credit'],
                'rows'           => $rows,
                'ending_debit'   => $endingSplit['debit'],
                'ending_credit'  => $endingSplit['credit'],
            ];
        }

        return $ledgers;
    }

    public function getOpeningBalanceSummary(string $startDate): array
    {
        $manualOpenings = AccountOpeningBalance::query()
            ->whereDate('period_date', '<=', $startDate)
            ->orderByDesc('period_date')
            ->orderByDesc('id')
            ->get()
            ->unique('account_id');

        $totalDebit  = 0.0;
        $totalCredit = 0.0;

        foreach ($manualOpenings as $item) {
            if ($item->position === 'debit') {
                $totalDebit += (float) $item->amount;
            } else {
                $totalCredit += (float) $item->amount;
            }
        }

        $diff = abs($totalDebit - $totalCredit);

        return [
            'total_debit'  => $totalDebit,
            'total_credit' => $totalCredit,
            'diff'         => $diff,
            'is_balanced'  => $diff < 0.01,
        ];
    }

    private function splitBalance(float $signed, bool $isDebitNormal): array
    {
        if ($isDebitNormal) {
            return ['debit' => $signed >= 0 ? $signed : 0.0, 'credit' => $signed < 0 ? abs($signed) : 0.0];
        }

        return ['debit' => $signed < 0 ? abs($signed) : 0.0, 'credit' => $signed >= 0 ? $signed : 0.0];
    }
}