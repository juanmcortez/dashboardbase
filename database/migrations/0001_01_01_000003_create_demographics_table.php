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
        Schema::create('demographics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demographicable_id');
            $table->string('demographicable_type');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('middle_name')->nullable();
            $table->text('social_security')->nullable();
            $table->string('gender')->nullable();
            $table->string('education_level')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamps();

            $table->unique(['demographicable_id', 'demographicable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demographics');
    }
};
