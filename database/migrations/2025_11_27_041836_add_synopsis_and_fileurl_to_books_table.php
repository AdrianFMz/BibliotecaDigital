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
        if (!Schema::hasTable('books')) {
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('author')->nullable();
            $t->string('genre')->nullable();
            $t->string('isbn')->nullable()->unique();
            $t->integer('publication_year')->nullable();
            $t->unsignedInteger('available_copies')->default(1);
            $t->string('cover_image')->nullable();
            $t->text('synopsis')->nullable();
            $t->string('file_url')->nullable();
            $t->timestamps();
        });
    }
    }
    public function down(): void {
        Schema::table('books', function (Blueprint $t) {
            $t->dropColumn(['synopsis','file_url']);
        });
    }
};
