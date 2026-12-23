<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class January2026JournalSeeder extends Seeder
{
    public function run(): void
    {
        $accountMap = Account::pluck('id', 'code');

        $entries = [
            // Saldo Awal per 01/01/2026 (Debit = Kredit = Rp3.896.157.612)
            [
                'entry_number'     => 'SA/2026/01/0001',
                'transaction_date' => '2026-01-01',
                'entry_type'       => 'opening',
                'description'      => 'Saldo Awal per 1 Januari 2026',
                'lines' => [
                    ['1110', 'Saldo Awal 01/01/2026', 2179633173, 0],
                    ['1130', 'Saldo Awal 01/01/2026', 371740460, 0],
                    ['1132', 'Saldo Awal 01/01/2026', 9475000, 0],
                    ['1133', 'Saldo Awal 01/01/2026', 670721979, 0],
                    ['1230', 'Saldo Awal 01/01/2026', 630372000, 0],
                    ['1240', 'Saldo Awal 01/01/2026', 34215000, 0],
                    ['1250', 'Saldo Awal 01/01/2026', 0, 81060500],
                    ['2130', 'Saldo Awal 01/01/2026', 0, 12697834],
                    ['2150', 'Saldo Awal 01/01/2026', 0, 6025853],
                    ['2210', 'Saldo Awal 01/01/2026', 0, 482725898],
                    ['3100', 'Saldo Awal 01/01/2026', 0, 1000000000],
                    ['3300', 'Saldo Awal 01/01/2026', 0, 1551516029],
                    ['3400', 'Saldo Awal 01/01/2026', 0, 762131498],
                ],
            ],

            // 28 Transaksi Jurnal Umum Januari 2026 (Debit = Kredit = Rp497.554.303)
            ['entry_number' => 'JU/2026/01/0001', 'transaction_date' => '2026-01-01', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS KES (OM)', 'lines' => [
                ['5550', 'BEBAN BPJS KES (OM)', 3070750, 0],
                ['1110', 'KAS DAN BANK', 0, 3070750],
            ]],
            ['entry_number' => 'JU/2026/01/0002', 'transaction_date' => '2026-01-01', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS KES (GENMAIN)', 'lines' => [
                ['5550', 'BEBAN BPJS KES (GENMAIN)', 2679600, 0],
                ['1110', 'KAS DAN BANK', 0, 2679600],
            ]],
            ['entry_number' => 'JU/2026/01/0003', 'transaction_date' => '2026-01-02', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS KES (MA4)', 'lines' => [
                ['5550', 'BEBAN BPJS KES (MA4)', 4200000, 0],
                ['1110', 'KAS DAN BANK', 0, 4200000],
            ]],
            ['entry_number' => 'JU/2026/01/0004', 'transaction_date' => '2026-01-02', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS TENAGA KERJA (OM)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (OM)', 6073943, 0],
                ['1110', 'KAS DAN BANK', 0, 6073943],
            ]],
            ['entry_number' => 'JU/2026/01/0005', 'transaction_date' => '2026-01-02', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS TENAGA KERJA & KES (PMC)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (PMC)', 2769200, 0],
                ['5550', 'BEBAN BPJS KES (PMC)', 1125000, 0],
                ['1110', 'KAS DAN BANK', 0, 3894200],
            ]],
            ['entry_number' => 'JU/2026/01/0006', 'transaction_date' => '2026-01-02', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS TENAGA KERJA (GENMAIN)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (GENMAIN)', 5300248, 0],
                ['1110', 'KAS DAN BANK', 0, 5300248],
            ]],
            ['entry_number' => 'JU/2026/01/0007', 'transaction_date' => '2026-01-05', 'entry_type' => 'regular', 'description' => 'BEBAN LAIN-LAIN', 'lines' => [
                ['5590', 'BEBAN LAIN-LAIN', 40000, 0],
                ['1110', 'KAS DAN BANK', 0, 40000],
            ]],
            ['entry_number' => 'JU/2026/01/0008', 'transaction_date' => '2026-01-05', 'entry_type' => 'regular', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 312086, 0],
                ['1110', 'KAS DAN BANK', 0, 312086],
            ]],
            ['entry_number' => 'JU/2026/01/0009', 'transaction_date' => '2026-01-07', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS TENAGA KERJA (MA4)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (MA4)', 8307600, 0],
                ['1110', 'KAS DAN BANK', 0, 8307600],
            ]],
            ['entry_number' => 'JU/2026/01/0010', 'transaction_date' => '2026-01-07', 'entry_type' => 'regular', 'description' => 'BEBAN KONSUMSI', 'lines' => [
                ['5575', 'BEBAN KONSUMSI', 245000, 0],
                ['1110', 'KAS DAN BANK', 0, 245000],
            ]],
            ['entry_number' => 'JU/2026/01/0011', 'transaction_date' => '2026-01-08', 'entry_type' => 'regular', 'description' => 'BEBAN WIFI', 'lines' => [
                ['5583', 'BEBAN WIFI', 168349, 0],
                ['1110', 'KAS DAN BANK', 0, 168349],
            ]],
            ['entry_number' => 'JU/2026/01/0012', 'transaction_date' => '2026-01-08', 'entry_type' => 'regular', 'description' => 'BEBAN ATK', 'lines' => [
                ['5570', 'BEBAN ATK', 782000, 0],
                ['1110', 'KAS DAN BANK', 0, 782000],
            ]],
            ['entry_number' => 'JU/2026/01/0013', 'transaction_date' => '2026-01-12', 'entry_type' => 'regular', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 150000, 0],
                ['1110', 'KAS DAN BANK', 0, 150000],
            ]],
            ['entry_number' => 'JU/2026/01/0014', 'transaction_date' => '2026-01-12', 'entry_type' => 'regular', 'description' => 'PPH 25 DIBAYAR DIMUKA', 'lines' => [
                ['1160', 'PPH 25 DIBAYAR DIMUKA', 618196, 0],
                ['1110', 'KAS DAN BANK', 0, 618196],
            ]],
            ['entry_number' => 'JU/2026/01/0015', 'transaction_date' => '2026-01-13', 'entry_type' => 'regular', 'description' => 'BEBAN OPERASIONAL PROYEK (BBM)', 'lines' => [
                ['5564', 'BEBAN OPERASIONAL PROYEK', 400000, 0],
                ['1110', 'KAS DAN BANK', 0, 400000],
            ]],
            ['entry_number' => 'JU/2026/01/0016', 'transaction_date' => '2026-01-13', 'entry_type' => 'regular', 'description' => 'BEBAN LAIN-LAIN', 'lines' => [
                ['5590', 'BEBAN LAIN-LAIN', 18000, 0],
                ['1110', 'KAS DAN BANK', 0, 18000],
            ]],
            ['entry_number' => 'JU/2026/01/0017', 'transaction_date' => '2026-01-15', 'entry_type' => 'regular', 'description' => 'BEBAN MATERAI', 'lines' => [
                ['5582', 'BEBAN MATERAI', 2000000, 0],
                ['1110', 'KAS DAN BANK', 0, 2000000],
            ]],
            ['entry_number' => 'JU/2026/01/0018', 'transaction_date' => '2026-01-19', 'entry_type' => 'regular', 'description' => 'BEBAN ATK', 'lines' => [
                ['5570', 'BEBAN ATK', 1006000, 0],
                ['1110', 'KAS DAN BANK', 0, 1006000],
            ]],
            ['entry_number' => 'JU/2026/01/0019', 'transaction_date' => '2026-01-19', 'entry_type' => 'regular', 'description' => 'BEBAN PAJAK (PPH 21)', 'lines' => [
                ['5581', 'BEBAN PAJAK (PPH 21)', 6562694, 0],
                ['2130', 'UTANG PAJAK (PPH 21)', 0, 6562694],
            ]],
            ['entry_number' => 'JU/2026/01/0020', 'transaction_date' => '2026-01-21', 'entry_type' => 'regular', 'description' => 'PEMBAYARAN UTANG PAJAK (PPH 21)', 'lines' => [
                ['2130', 'UTANG PAJAK (PPH 21)', 3279396, 0],
                ['1110', 'KAS DAN BANK', 0, 3279396],
            ]],
            ['entry_number' => 'JU/2026/01/0021', 'transaction_date' => '2026-01-25', 'entry_type' => 'regular', 'description' => 'BEBAN BPJS TENAGA KERJA (PERKANTORAN)', 'lines' => [
                ['5551', 'BEBAN BPJS TENAGA KERJA (PERKANTORAN)', 6128501, 0],
                ['1110', 'KAS DAN BANK', 0, 6128501],
            ]],
            ['entry_number' => 'JU/2026/01/0022', 'transaction_date' => '2026-01-25', 'entry_type' => 'regular', 'description' => 'BEBAN BUNGA BANK', 'lines' => [
                ['5572', 'BEBAN BUNGA BANK', 50000000, 0],
                ['1110', 'KAS DAN BANK', 0, 50000000],
            ]],
            ['entry_number' => 'JU/2026/01/0023', 'transaction_date' => '2026-01-25', 'entry_type' => 'regular', 'description' => 'BEBAN LISTRIK & TELEPON', 'lines' => [
                ['5530', 'BEBAN LISTRIK & TELEPON', 800000, 0],
                ['1110', 'KAS DAN BANK', 0, 800000],
            ]],
            ['entry_number' => 'JU/2026/01/0024', 'transaction_date' => '2026-01-26', 'entry_type' => 'regular', 'description' => 'BEBAN GAJI TENAGA KERJA LANGSUNG (PMC, MA4, OM, GM, RUMPUT)', 'lines' => [
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (PMC)', 34751587, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (MA4)', 138532851, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (OM)', 102597796, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (GM)', 69351851, 0],
                ['5510', 'BEBAN GAJI TENAGA KERJA LANGSUNG (RUMPUT)', 24717280, 0],
                ['1110', 'KAS DAN BANK', 0, 369951365],
            ]],
            ['entry_number' => 'JU/2026/01/0025', 'transaction_date' => '2026-01-30', 'entry_type' => 'regular', 'description' => 'BEBAN GAJI KARYAWAN KANTOR', 'lines' => [
                ['5511', 'BEBAN GAJI KARYAWAN KANTOR', 13000000, 0],
                ['1110', 'KAS DAN BANK', 0, 13000000],
            ]],
            ['entry_number' => 'JU/2026/01/0026', 'transaction_date' => '2026-01-30', 'entry_type' => 'regular', 'description' => 'BEBAN SEWA KANTOR', 'lines' => [
                ['5584', 'BEBAN SEWA KANTOR', 2000000, 0],
                ['1110', 'KAS DAN BANK', 0, 2000000],
            ]],
            ['entry_number' => 'JU/2026/01/0027', 'transaction_date' => '2026-01-31', 'entry_type' => 'regular', 'description' => 'BEBAN PENYUSUTAN (Mobil Innova)', 'lines' => [
                ['5540', 'BEBAN PENYUSUTAN (Mobil Innova)', 2572500, 0],
                ['1250', 'AKUMULASI PENYUSUTAN (Mobil Innova)', 0, 2572500],
            ]],
            ['entry_number' => 'JU/2026/01/0028', 'transaction_date' => '2026-01-31', 'entry_type' => 'regular', 'description' => 'BEBAN PENYUSUTAN (Mobil Hylux)', 'lines' => [
                ['5540', 'BEBAN PENYUSUTAN (Mobil Hylux)', 3993875, 0],
                ['1250', 'AKUMULASI PENYUSUTAN (Mobil Hylux)', 0, 3993875],
            ]],
        ];

        DB::transaction(function () use ($entries, $accountMap) {
            foreach ($entries as $item) {
                if (JournalEntry::withTrashed()->where('entry_number', $item['entry_number'])->exists()) {
                    continue;
                }

                $entry = JournalEntry::create([
                    'entry_number'     => $item['entry_number'],
                    'transaction_date' => $item['transaction_date'],
                    'entry_type'       => $item['entry_type'],
                    'description'      => $item['description'],
                ]);

                $lines = [];
                $debitSum = 0;
                $creditSum = 0;

                foreach ($item['lines'] as [$code, $lineDesc, $debit, $credit]) {
                    $accountId = $accountMap[$code]
                        ?? throw new RuntimeException("Kode akun {$code} tidak ditemukan. Jalankan AccountSeeder terlebih dahulu.");

                    $debitSum += $debit;
                    $creditSum += $credit;

                    $lines[] = [
                        'account_id'       => $accountId,
                        'line_description' => $lineDesc,
                        'debit'            => $debit,
                        'credit'           => $credit,
                    ];
                }

                if ($debitSum !== $creditSum) {
                    throw new RuntimeException("Entri {$item['entry_number']} tidak balance (D:{$debitSum} vs K:{$creditSum}).");
                }

                $entry->lines()->createMany($lines);
            }
        });
    }
}