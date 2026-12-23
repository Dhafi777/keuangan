<?php

namespace App\Services;

use App\Models\Account;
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

        $openingRows = DB::table('journal_entry_lines as l')
            ->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereNull('e.deleted_at')
            ->whereIn('l.account_id', $accountIds)
            ->where(function ($q) use ($startDate) {
                $q->where(fn ($sub) => $sub->where('e.entry_type', 'opening')->whereDate('e.transaction_date', '<=', $startDate))
                  ->orWhere(fn ($sub) => $sub->where('e.entry_type', 'regular')->whereDate('e.transaction_date', '<', $startDate));
            })
            ->groupBy('l.account_id')
            ->selectRaw('l.account_id, SUM(l.debit) as total_debit, SUM(l.credit) as total_credit')
            ->get()
            ->keyBy('account_id');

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
            $op = $openingRows->get($account->id);
            $mutations = $mutationRows->get($account->id, collect());

            if (!$accountId && !$op && $mutations->isEmpty()) {
                continue;
            }

            $isDebitNormal = $account->normal_balance === 'debit';
            $running = $op
                ? ($isDebitNormal
                    ? (float) $op->total_debit - (float) $op->total_credit
                    : (float) $op->total_credit - (float) $op->total_debit)
                : 0.0;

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

            $ledgers[] = [
                'account'        => $account,
                'opening_debit'  => $openingSplit['debit'],
                'opening_credit' => $openingSplit['credit'],
                'rows'           => $rows,
                'ending_debit'   => $endingSplit['debit'],
                'ending_credit'  => $endingSplit['credit'],
            ];
        }

        return $ledgers;
    }

    private function splitBalance(float $signed, bool $isDebitNormal): array
    {
        if ($isDebitNormal) {
            return ['debit' => $signed >= 0 ? $signed : 0.0, 'credit' => $signed < 0 ? abs($signed) : 0.0];
        }

        return ['debit' => $signed < 0 ? abs($signed) : 0.0, 'credit' => $signed >= 0 ? $signed : 0.0];
    }
}