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
    Schema::create('treatments', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // S01, S02, dst
        $table->foreignId('disease_id')->constrained()->onDelete('cascade');
        $table->text('description');
        $table->integer('order')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
