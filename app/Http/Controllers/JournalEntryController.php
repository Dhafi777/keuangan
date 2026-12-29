<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveJournalEntryRequest;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Services\JournalEntryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JournalEntryController extends Controller
{
    private const ALLOWED_TABS = ['semua', 'harian', 'ada_bukti', 'tanpa_bukti', 'saldo_awal', 'terhapus'];

    public function index(Request $request): View
    {
        $requestedStatus = $request->string('status', 'semua')->toString();
        $status = in_array($requestedStatus, self::ALLOWED_TABS, true) ? $requestedStatus : 'semua';

        // Counter per tab agar tidak ada data "tersembunyi"
        $countRow = DB::table('journal_entries')
            ->selectRaw("
                SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as semua,
                SUM(CASE WHEN deleted_at IS NULL AND entry_type = 'regular' THEN 1 ELSE 0 END) as harian,
                SUM(CASE WHEN deleted_at IS NULL AND entry_type = 'regular' AND attachment_path IS NOT NULL THEN 1 ELSE 0 END) as ada_bukti,
                SUM(CASE WHEN deleted_at IS NULL AND entry_type = 'regular' AND attachment_path IS NULL THEN 1 ELSE 0 END) as tanpa_bukti,
                SUM(CASE WHEN deleted_at IS NULL AND entry_type = 'opening' THEN 1 ELSE 0 END) as saldo_awal,
                SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as terhapus
            ")
            ->first();

        $tabCounts = [
            'semua'       => (int) ($countRow->semua ?? 0),
            'harian'      => (int) ($countRow->harian ?? 0),
            'ada_bukti'   => (int) ($countRow->ada_bukti ?? 0),
            'tanpa_bukti' => (int) ($countRow->tanpa_bukti ?? 0),
            'saldo_awal'  => (int) ($countRow->saldo_awal ?? 0),
            'terhapus'    => (int) ($countRow->terhapus ?? 0),
        ];

        $baseQuery = JournalEntry::query();

        match ($status) {
            'harian'      => $baseQuery->where('entry_type', 'regular'),
            'ada_bukti'   => $baseQuery->where('entry_type', 'regular')->whereNotNull('attachment_path'),
            'tanpa_bukti' => $baseQuery->where('entry_type', 'regular')->whereNull('attachment_path'),
            'saldo_awal'  => $baseQuery->where('entry_type', 'opening'),
            'terhapus'    => $baseQuery->onlyTrashed(),
            default       => null, // 'semua': seluruh jurnal aktif (Harian + Saldo Awal)
        };

        if ($search = trim($request->string('q')->toString())) {
            $baseQuery->where(fn ($q) => $q
                ->where('entry_number', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
            );
        }

        if ($request->filled('start_date')) {
            $baseQuery->whereDate('transaction_date', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $baseQuery->whereDate('transaction_date', '<=', $request->input('end_date'));
        }

        $totalsByType = DB::table('journal_entry_lines as l')
            ->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereIn('l.journal_entry_id', (clone $baseQuery)->select('id'))
            ->groupBy('e.entry_type')
            ->selectRaw('e.entry_type, COALESCE(SUM(l.debit), 0) as debit, COALESCE(SUM(l.credit), 0) as credit')
            ->get()
            ->keyBy('entry_type');

        $regularTotals = $totalsByType->get('regular');
        $openingTotals = $totalsByType->get('opening');

        $totals = (object) [
            'debit'  => (float) ($regularTotals->debit ?? 0) + (float) ($openingTotals->debit ?? 0),
            'credit' => (float) ($regularTotals->credit ?? 0) + (float) ($openingTotals->credit ?? 0),
        ];

        $entries = $baseQuery
            ->with('lines.account')
            ->withSum('lines as total_debit', 'debit')
            ->withSum('lines as total_credit', 'credit')
            ->orderByRaw("CASE WHEN entry_type = 'opening' THEN 0 ELSE 1 END")
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('journal-entries.index', compact(
            'entries',
            'status',
            'totals',
            'regularTotals',
            'openingTotals',
            'tabCounts'
        ));
    }

    public function create(): View
    {
        $accounts = Account::postable()->orderBy('code')->get();

        return view('journal-entries.create', compact('accounts'));
    }

    public function store(SaveJournalEntryRequest $request, JournalEntryService $service): RedirectResponse
    {
        $entry = $service->create($request->validated(), $request->file('attachment'));

        return redirect()
            ->route('jurnal-umum.show', $entry)
            ->with('success', "Jurnal {$entry->entry_number} berhasil disimpan.");
    }

    public function show(JournalEntry $journalEntry): View
    {
        $journalEntry->load('lines.account');

        return view('journal-entries.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry): View
    {
        $journalEntry->load('lines.account');
        $accounts = Account::postable()->orderBy('code')->get();

        return view('journal-entries.edit', compact('journalEntry', 'accounts'));
    }

    public function update(
        SaveJournalEntryRequest $request,
        JournalEntry $journalEntry,
        JournalEntryService $service
    ): RedirectResponse {
        $service->update($journalEntry, $request->validated(), $request->file('attachment'));

        return redirect()
            ->route('jurnal-umum.show', $journalEntry)
            ->with('success', "Jurnal {$journalEntry->entry_number} berhasil diperbarui.");
    }

    public function destroy(Request $request, JournalEntry $journalEntry, JournalEntryService $service): RedirectResponse
    {
        $service->delete($journalEntry);

        $status = in_array($request->input('status'), self::ALLOWED_TABS, true)
            ? $request->input('status')
            : 'semua';

        return redirect()
            ->route('jurnal-umum.index', ['status' => $status])
            ->with('success', "Jurnal {$journalEntry->entry_number} dipindahkan ke tab Terhapus.");
    }

    public function restore(JournalEntry $journalEntry, JournalEntryService $service): RedirectResponse
    {
        $service->restore($journalEntry);

        return redirect()
            ->route('jurnal-umum.index', ['status' => 'terhapus'])
            ->with('success', "Jurnal {$journalEntry->entry_number} berhasil dipulihkan.");
    }

    public function forceDelete(JournalEntry $journalEntry, JournalEntryService $service): RedirectResponse
    {
        $number = $journalEntry->entry_number;
        $service->forceDelete($journalEntry);

        return redirect()
            ->route('jurnal-umum.index', ['status' => 'terhapus'])
            ->with('success', "Jurnal {$number} berhasil dihapus permanen beserta file buktinya.");
    }
}