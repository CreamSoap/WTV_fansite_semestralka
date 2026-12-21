<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wiki_pages_categories', function (Blueprint $table) {
            $table->foreignId('page_id')
                ->constrained('wiki_pages')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('wiki_categories')
                ->cascadeOnDelete();

            $table->primary(['page_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wiki_pages_categories');
    }
};
