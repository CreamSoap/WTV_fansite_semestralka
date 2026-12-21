<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_items', function (Blueprint $table) {
            $table->id();

            // Original URL of the social media post.
            $table->string('link')->unique();

            // Platform: twitter, instagram or youtube.
            $table->string('platform', 20);

            // Optional title or description for the post.
            $table->string('title')->nullable();

            // Original publication date, not the import date.
            $table->dateTime('published_at');

            // Number of visits through our website.
            $table->unsignedBigInteger('clicks')->default(0);

            $table->timestamps();

            // Useful indexes for retrieving and sorting news.
            $table->index(['platform', 'published_at']);
            $table->index('clicks');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_items');
    }
};