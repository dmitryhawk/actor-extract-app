<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actors', function (Blueprint $table) {
            $table->id();

            $table->string('email')->unique();
            $table->longText('description');

            $table->binary('description_sha256', 32)->storedAs(
                "UNHEX(SHA2(description, 256))"
            );

            $table->string('first_name');
            $table->string('last_name');
            $table->string('address')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->unsignedSmallInteger('weight')->nullable();
            $table->unsignedTinyInteger('age')->nullable();

            $table->timestamps();

            $table->unique('description_sha256', 'uniq_description_sha256');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actors');
    }
};
