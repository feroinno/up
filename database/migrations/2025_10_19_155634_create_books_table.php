<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('fullname', 255)->index();
            $table->foreignId('type_of_book_id')->constrained('type_of_books');
            $table->foreignId('author_id')->constrained('authors');
            $table->foreignId('publishing_id')->constrained('publishings');
            $table->year('year_of_publish');
            $table->unsignedInteger('count_of_sheets');
            $table->unsignedInteger('count_of_items')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
};
