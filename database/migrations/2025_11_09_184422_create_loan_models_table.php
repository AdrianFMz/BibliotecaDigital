<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('loans', function (Blueprint $t) {
        $t->id();
        $t->foreignId('user_id')->constrained()->cascadeOnDelete();
        $t->foreignId('book_id')->constrained('books')->cascadeOnDelete();
        $t->enum('status', ['requested','approved','returned'])->default('requested');
        $t->timestamp('loaned_at')->nullable();
        $t->timestamp('due_at')->nullable();
        $t->timestamp('returned_at')->nullable();
        $t->timestamps();

        $t->index(['user_id','book_id','status']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_models');
    }
};
