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
        Schema::create('managebooks', function(Blueprint $table)
        {
            $table->id();
            $table->string("Books");
            $table->string("borrower_name")->unique();
            $table->string("categories")->unique();
            $table->unsignedBigInteger('authors_id');
            $table->unsignedBigInteger('categories_id');
            $table->timestamps();

        $table->foreign('authors_id')->references('id')->on('authors')->onDelete('cascade');
        $table->foreign('categories_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
