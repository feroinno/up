<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_books_actions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('books_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->index();
            $table->foreignId('reader_id')->constrained('readers')->index();
            $table->date('get_date');
            $table->date('return_date')->nullable();
            $table->unsignedInteger('count')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('books_actions');
    }
};
