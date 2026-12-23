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
    public function index(Request $request): View
    {
        $status = $request->string('status', 'semua')->toString();

        $baseQuery = JournalEntry::query();

        match ($status) {
            'ada_bukti'   => $baseQuery->where('entry_type', 'regular')->whereNotNull('attachment_path'),
            'tanpa_bukti' => $baseQuery->where('entry_type', 'regular')->whereNull('attachment_path'),
            'saldo_awal'  => $baseQuery->where('entry_type', 'opening'),
            'terhapus'    => $baseQuery->onlyTrashed(),
            default       => $baseQuery->where('entry_type', 'regular'),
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

        $totals = DB::table('journal_entry_lines')
            ->whereIn('journal_entry_id', (clone $baseQuery)->select('id'))
            ->selectRaw('COALESCE(SUM(debit), 0) as debit, COALESCE(SUM(credit), 0) as credit')
            ->first();

        $entries = $baseQuery
            ->with('lines.account')
            ->withSum('lines as total_debit', 'debit')
            ->withSum('lines as total_credit', 'credit')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('journal-entries.index', compact('entries', 'status', 'totals'));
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

    public function destroy(JournalEntry $journalEntry, JournalEntryService $service): RedirectResponse
    {
        $service->delete($journalEntry);

        return redirect()
            ->route('jurnal-umum.index')
            ->with('success', "Jurnal {$journalEntry->entry_number} dipindahkan ke tab Terhapus.");
    }

    public function restore(JournalEntry $journalEntry, JournalEntryService $service): RedirectResponse
    {
        $service->restore($journalEntry);

        return redirect()
            ->route('jurnal-umum.index', ['status' => 'terhapus'])
            ->with('success', "Jurnal {$journalEntry->entry_number} berhasil dipulihkan.");
    }
}