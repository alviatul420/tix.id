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
        Schema::create('tikers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('schdule_id')->constrained('schedules');
            $table->foreignId('promo_id')->nullable()->constrained('promos'); //nullable memperbolehkan data tidak diisi
            $table->string('rows_of_seats');
            $table->integer('quantity');
            $table->integer('total_price');
            $table->date('date');
            $table->boolean('actived');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tikers');
    }
};
