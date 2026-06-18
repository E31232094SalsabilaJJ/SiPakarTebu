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
    Schema::create('disease_symptoms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('disease_id')->constrained()->onDelete('cascade');
        $table->foreignId('symptom_id')->constrained()->onDelete('cascade');
        $table->float('cf_value')->default(0.5);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disease_symptoms');
    }
};
