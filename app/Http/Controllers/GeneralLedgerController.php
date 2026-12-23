<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\GeneralLedgerService;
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

        $ledgers = $service->getLedger($accountId, $startDate, $endDate);

        return view('general-ledger.index', compact(
            'accounts',
            'accountId',
            'startDate',
            'endDate',
            'ledgers'
        ));
    }
}