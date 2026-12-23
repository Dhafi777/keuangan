<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->string('entry_number', 30)->unique();
            $table->date('transaction_date')->index();
            $table->string('entry_type', 20)->default('regular')->index(); // regular, opening
            $table->string('reference_note', 100)->nullable();
            $table->string('description');
            $table->string('attachment_path')->nullable(); // Opsional
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};