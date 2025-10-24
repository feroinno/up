<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_readers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('readers', function (Blueprint $table) {
            $table->id();
            $table->string('lastname', 100);
            $table->string('firstname', 100);
            $table->string('patronymic', 100)->nullable();
            $table->enum('type_of_reader', ['teacher', 'student', 'other']);
            $table->foreignId('group_id')->nullable()->constrained('groups');
            $table->boolean('can_get_books')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('readers');
    }
};
