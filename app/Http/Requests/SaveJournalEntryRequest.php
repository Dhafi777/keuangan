<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveJournalEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_date'          => ['required', 'date'],
            'entry_type'                => ['nullable', Rule::in(['regular', 'opening'])],
            'reference_note'            => ['nullable', 'string', 'max:100'],
            'description'               => ['required', 'string', 'max:255'],
            'attachment'                => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'lines'                     => ['required', 'array', 'min:2'],
            'lines.*.account_id'        => [
                'required',
                'integer',
                Rule::exists('accounts', 'id')
                    ->where('is_header', false)
                    ->where('is_active', true),
            ],
            'lines.*.line_description'  => ['nullable', 'string', 'max:255'],
            'lines.*.debit'             => ['nullable', 'numeric', 'min:0'],
            'lines.*.credit'            => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $lines = $this->input('lines', []);
                $totalDebitCents = 0;
                $totalCreditCents = 0;

                foreach ($lines as $index => $line) {
                    $debit  = (float) ($line['debit'] ?? 0);
                    $credit = (float) ($line['credit'] ?? 0);
                    $row    = $index + 1;

                    if ($debit > 0 && $credit > 0) {
                        $validator->errors()->add("lines.{$index}.debit", "Baris {$row}: isi salah satu antara Debit atau Kredit, tidak boleh keduanya.");
                    }

                    if ($debit == 0.0 && $credit == 0.0) {
                        $validator->errors()->add("lines.{$index}.debit", "Baris {$row}: nominal Debit atau Kredit wajib lebih dari 0.");
                    }

                    $totalDebitCents  += (int) round($debit * 100);
                    $totalCreditCents += (int) round($credit * 100);
                }

                if ($totalDebitCents <= 0) {
                    $validator->errors()->add('lines', 'Total nominal jurnal harus lebih dari Rp 0.');
                } elseif ($totalDebitCents !== $totalCreditCents) {
                    $validator->errors()->add('lines', 'Total Debit dan Total Kredit harus balance (seimbang).');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_date.required'  => 'Tanggal transaksi wajib diisi.',
            'description.required'       => 'Keterangan umum wajib diisi.',
            'attachment.mimes'           => 'Bukti transaksi harus berformat JPG, JPEG, PNG, atau PDF.',
            'attachment.max'             => 'Ukuran bukti transaksi maksimal 5 MB.',
            'lines.min'                  => 'Minimal harus ada 2 baris akun.',
            'lines.*.account_id.required'=> 'Akun pada setiap baris wajib dipilih.',
            'lines.*.account_id.exists'  => 'Akun yang dipilih tidak valid atau bukan akun aktif.',
            'lines.*.debit.min'          => 'Nominal Debit tidak boleh negatif.',
            'lines.*.credit.min'         => 'Nominal Kredit tidak boleh negatif.',
        ];
    }
}