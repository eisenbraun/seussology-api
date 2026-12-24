<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_sort');
            $table->year('year_published');
            $table->text('description');
            $table->string('book_cover')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
