<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Services\JournalEntryService;
use Illuminate\Database\Seeder;
use RuntimeException;

class RemainingJanuary2026Seeder extends Seeder
{
    public function run(JournalEntryService $service): void
    {
        $accountMap = Account::pluck('id', 'code');

        // Sisa 23 transaksi (setelah 02/01/26 BPJS PMC) — Total Debit = Kredit = Rp477.635.810
        $entries = [
            ['date' => '2026-01-02', 'description' => 'BEBAN BPJS TENAGA KERJA (GENMAIN)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (GENMAIN)', 5300248, 0],
                ['1110', 'KAS DAN BANK', 0, 5300248],
            ]],
            ['date' => '2026-01-05', 'description' => 'BEBAN LAIN-LAIN', 'lines' => [
                ['5590', 'BEBAN LAIN-LAIN', 40000, 0],
                ['1110', 'KAS DAN BANK', 0, 40000],
            ]],
            ['date' => '2026-01-05', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 312086, 0],
                ['1110', 'KAS DAN BANK', 0, 312086],
            ]],
            ['date' => '2026-01-07', 'description' => 'BEBAN BPJS TENAGA KERJA (MA4)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (MA4)', 8307600, 0],
                ['1110', 'KAS DAN BANK', 0, 8307600],
            ]],
            ['date' => '2026-01-07', 'description' => 'BEBAN KONSUMSI', 'lines' => [
                ['5575', 'BEBAN KONSUMSI', 245000, 0],
                ['1110', 'KAS DAN BANK', 0, 245000],
            ]],
            ['date' => '2026-01-08', 'description' => 'BEBAN WIFI', 'lines' => [
                ['5583', 'BEBAN WIFI', 168349, 0],
                ['1110', 'KAS DAN BANK', 0, 168349],
            ]],
            ['date' => '2026-01-08', 'description' => 'BEBAN ATK', 'lines' => [
                ['5570', 'BEBAN ATK', 782000, 0],
                ['1110', 'KAS DAN BANK', 0, 782000],
            ]],
            ['date' => '2026-01-12', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 150000, 0],
                ['1110', 'KAS DAN BANK', 0, 150000],
            ]],
            ['date' => '2026-01-12', 'description' => 'PPH 25 DIBAYAR DIMUKA', 'lines' => [
                ['1160', 'PPH 25 DIBAYAR DIMUKA', 618196, 0],
                ['1110', 'KAS DAN BANK', 0, 618196],
            ]],
            ['date' => '2026-01-13', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 400000, 0],
                ['1110', 'KAS DAN BANK', 0, 400000],
            ]],
            ['date' => '2026-01-13', 'description' => 'BEBAN LAIN-LAIN', 'lines' => [
                ['5590', 'BEBAN LAIN-LAIN', 18000, 0],
                ['1110', 'KAS DAN BANK', 0, 18000],
            ]],
            ['date' => '2026-01-15', 'description' => 'BEBAN MATERAI', 'lines' => [
                ['5582', 'BEBAN MATERAI', 2000000, 0],
                ['1110', 'KAS DAN BANK', 0, 2000000],
            ]],
            ['date' => '2026-01-19', 'description' => 'BEBAN ATK', 'lines' => [
                ['5570', 'BEBAN ATK', 1006000, 0],
                ['1110', 'KAS DAN BANK', 0, 1006000],
            ]],
            ['date' => '2026-01-19', 'description' => 'BEBAN PAJAK (PPH 21)', 'lines' => [
                ['5581', 'BEBAN PAJAK (PPH 21)', 6562694, 0],
                ['2130', 'UTANG PAJAK (PPH 21)', 0, 6562694],
            ]],
            ['date' => '2026-01-21', 'description' => 'PEMBAYARAN UTANG PAJAK (PPH 21)', 'lines' => [
                ['2130', 'UTANG PAJAK (PPH 21)', 3279396, 0],
                ['1110', 'KAS DAN BANK', 0, 3279396],
            ]],
            ['date' => '2026-01-25', 'description' => 'BEBAN BPJS TENAGA KERJA (PERKANTORAN)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (PERKANTORAN)', 6128501, 0],
                ['1110', 'KAS DAN BANK', 0, 6128501],
            ]],
            ['date' => '2026-01-25', 'description' => 'BEBAN BUNGA BANK', 'lines' => [
                ['5572', 'BEBAN BUNGA BANK', 50000000, 0],
                ['1110', 'KAS DAN BANK', 0, 50000000],
            ]],
            ['date' => '2026-01-25', 'description' => 'BEBAN LISTRIK & TELEPON', 'lines' => [
                ['5530', 'BEBAN LISTRIK & TELEPON', 800000, 0],
                ['1110', 'KAS DAN BANK', 0, 800000],
            ]],
            ['date' => '2026-01-26', 'description' => 'BEBAN GAJI TENAGA KERJA LANGSUNG (PMC, MA4, OM, GM, RUMPUT)', 'lines' => [
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (PMC)', 34751587, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (MA4)', 138532851, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (OM)', 102597796, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (GM)', 69351851, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (RUMPUT)', 24717280, 0],
                ['1110', 'KAS DAN BANK', 0, 369951365],
            ]],
            ['date' => '2026-01-30', 'description' => 'BEBAN GAJI KARYAWAN KANTOR', 'lines' => [
                ['5511', 'BEBAN GAJI KARYAWAN KANTOR', 13000000, 0],
                ['1110', 'KAS DAN BANK', 0, 13000000],
            ]],
            ['date' => '2026-01-30', 'description' => 'BEBAN SEWA KANTOR', 'lines' => [
                ['5584', 'BEBAN SEWA KANTOR', 2000000, 0],
                ['1110', 'KAS DAN BANK', 0, 2000000],
            ]],
            ['date' => '2026-01-31', 'description' => 'BEBAN PENYUSUTAN (Mobil Innova)', 'lines' => [
                ['5540', 'BEBAN PENYUSUTAN (Mobil Innova)', 2572500, 0],
                ['1250', 'AKUMULASI PENYUSUTAN (Mobil Innova)', 0, 2572500],
            ]],
            ['date' => '2026-01-31', 'description' => 'BEBAN PENYUSUTAN (Mobil Hylux)', 'lines' => [
                ['5540', 'BEBAN PENYUSUTAN (Mobil Hylux)', 3993875, 0],
                ['1250', 'AKUMULASI PENYUSUTAN (Mobil Hylux)', 0, 3993875],
            ]],
        ];

        foreach ($entries as $item) {
            $exists = JournalEntry::query()
                ->where('entry_type', 'regular')
                ->whereDate('transaction_date', $item['date'])
                ->where('description', $item['description'])
                ->exists();

            if ($exists) {
                continue;
            }

            $lines = [];
            foreach ($item['lines'] as [$code, $lineDesc, $debit, $credit]) {
                $accountId = $accountMap[$code]
                    ?? throw new RuntimeException("Kode akun {$code} tidak ditemukan. Jalankan AccountSeeder terlebih dahulu.");

                $lines[] = [
                    'account_id'       => $accountId,
                    'line_description' => $lineDesc,
                    'debit'            => $debit,
                    'credit'           => $credit,
                ];
            }

            $service->create([
                'transaction_date' => $item['date'],
                'entry_type'       => 'regular',
                'description'      => $item['description'],
                'lines'            => $lines,
            ]);
        }
    }
}