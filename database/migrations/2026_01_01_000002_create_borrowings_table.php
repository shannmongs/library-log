<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('borrower_name');
            $table->string('borrower_id_number')->nullable();
            $table->date('borrowed_at');            // defaults to today (see Borrowing model)
            $table->date('due_date');
            $table->date('returned_at')->nullable(); // null = not yet returned
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
