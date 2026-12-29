<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountOpeningBalance;
use App\Services\GeneralLedgerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneralLedgerController extends Controller
{
    public function index(Request $request, GeneralLedgerService $service): View
    {
        $accounts  = Account::postable()->orderBy('code')->get();
        $accountId = $request->filled('account_id') ? (int) $request->input('account_id') : null;
        $startDate = $request->input('start_date', '2026-01-01');
        $endDate   = $request->input('end_date', '2026-01-31');

        $ledgers        = $service->getLedger($accountId, $startDate, $endDate);
        $openingSummary = $service->getOpeningBalanceSummary($startDate);

        return view('general-ledger.index', compact(
            'accounts',
            'accountId',
            'startDate',
            'endDate',
            'ledgers',
            'openingSummary'
        ));
    }

    public function storeOpeningBalance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_id'  => ['required', 'exists:accounts,id'],
            'period_date' => ['required', 'date'],
            'position'    => ['required', 'in:debit,credit'],
            'amount'      => ['required', 'numeric', 'min:0'],
        ]);

        if ((float) $validated['amount'] <= 0) {
            AccountOpeningBalance::where('account_id', $validated['account_id'])
                ->whereDate('period_date', $validated['period_date'])
                ->delete();

            $message = 'Saldo awal berhasil dikosongkan.';
        } else {
            AccountOpeningBalance::updateOrCreate(
                [
                    'account_id'  => $validated['account_id'],
                    'period_date' => $validated['period_date'],
                ],
                [
                    'position' => $validated['position'],
                    'amount'   => $validated['amount'],
                ]
            );

            $message = 'Saldo awal akun berhasil disimpan.';
        }

        return back()->with('success', $message);
    }
}