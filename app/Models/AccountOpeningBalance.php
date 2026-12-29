<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountOpeningBalance extends Model
{
    protected $fillable = [
        'account_id',
        'period_date',
        'position',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'period_date' => 'date',
            'amount'      => 'decimal:2',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}