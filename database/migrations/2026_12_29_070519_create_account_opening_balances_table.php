<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_opening_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->date('period_date')->index();      // Tanggal berlaku saldo awal (diisi manual user)
            $table->string('position', 10);            // 'debit' atau 'credit'
            $table->decimal('amount', 18, 2)->default(0);
            $table->timestamps();

            // 1 akun hanya boleh punya 1 saldo awal per tanggal periode yang sama
            $table->unique(['account_id', 'period_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_opening_balances');
    }
};