<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('title' , 100);
            $table->string('tag1' , 100)->nullable();
            $table->string('tag2' , 100)->nullable();
            $table->string('tag3' , 100)->nullable();
            $table->string('tag4' , 100)->nullable();
            $table->string('tag5' , 100)->nullable();
            $table->text('description', 255)->nullable();
            $table->text('description2' , 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
