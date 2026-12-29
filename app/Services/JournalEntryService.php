<?php

namespace App\Services;

use App\Models\JournalEntry;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JournalEntryService
{
    public function create(array $data, ?UploadedFile $attachment = null): JournalEntry
    {
        return DB::transaction(function () use ($data, $attachment) {
            $type = $data['entry_type'] ?? 'regular';
            $path = $attachment?->store('journal-attachments', 'public');

            $entry = JournalEntry::create([
                'entry_number'     => $this->generateEntryNumber($data['transaction_date'], $type),
                'transaction_date' => $data['transaction_date'],
                'entry_type'       => $type,
                'reference_note'   => $data['reference_note'] ?? null,
                'description'      => $data['description'],
                'attachment_path'  => $path,
            ]);

            $this->syncLines($entry, $data['lines']);

            return $entry->load('lines.account');
        });
    }

    public function update(JournalEntry $entry, array $data, ?UploadedFile $attachment = null): JournalEntry
    {
        return DB::transaction(function () use ($entry, $data, $attachment) {
            $oldPath = $entry->attachment_path;
            $newPath = $attachment ? $attachment->store('journal-attachments', 'public') : $oldPath;

            $entry->update([
                'transaction_date' => $data['transaction_date'],
                'reference_note'   => $data['reference_note'] ?? null,
                'description'      => $data['description'],
                'attachment_path'  => $newPath,
            ]);

            $entry->lines()->delete();
            $this->syncLines($entry, $data['lines']);

            if ($attachment && $oldPath) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($oldPath));
            }

            return $entry->load('lines.account');
        });
    }

    public function delete(JournalEntry $entry): void
    {
        // Soft delete: file bukti tidak dihapus agar tetap utuh saat dipulihkan
        $entry->delete();
    }

    public function restore(JournalEntry $entry): void
    {
        $entry->restore();
    }

    public function forceDelete(JournalEntry $entry): void
    {
        $attachmentPath = $entry->attachment_path;

        DB::transaction(function () use ($entry, $attachmentPath) {
            // Menghapus header jurnal (baris detail ikut terhapus karena cascadeOnDelete)
            $entry->forceDelete();

            // Hapus file bukti dari disk hanya setelah transaksi DB berhasil
            if ($attachmentPath) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($attachmentPath));
            }
        });
    }

    private function generateEntryNumber(string $date, string $type): string
    {
        $prefix  = $type === 'opening' ? 'SA' : 'JU';
        $ym      = Carbon::parse($date)->format('Y/m');
        $pattern = "{$prefix}/{$ym}/";

        $last = JournalEntry::withTrashed()
            ->where('entry_number', 'like', $pattern . '%')
            ->lockForUpdate()
            ->orderByDesc('entry_number')
            ->value('entry_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $pattern . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function syncLines(JournalEntry $entry, array $lines): void
    {
        $rows = collect($lines)->map(fn (array $line) => [
            'account_id'       => $line['account_id'],
            'line_description' => $line['line_description'] ?? null,
            'debit'            => (float) ($line['debit'] ?? 0),
            'credit'           => (float) ($line['credit'] ?? 0),
        ])->all();

        $entry->lines()->createMany($rows);
    }
}