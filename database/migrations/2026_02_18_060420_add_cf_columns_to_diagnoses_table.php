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
    Schema::table('diagnoses', function (Blueprint $table) {
        $table->string('disease_name')->nullable()->after('symptoms');
        $table->text('treatment')->nullable()->after('disease_name');
        $table->float('confidence')->default(0)->after('treatment');
        $table->json('cf_results')->nullable()->after('confidence');
    });
}

public function down(): void
{
    Schema::table('diagnoses', function (Blueprint $table) {
        $table->dropColumn(['disease_name', 'treatment', 'confidence', 'cf_results']);
    });
}
};
