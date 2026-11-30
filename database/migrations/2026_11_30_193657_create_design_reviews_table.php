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
    Schema::create('design_reviews', function (Blueprint $table) {
        $table->id();
        $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
        $table->string('reviewer_type', 30); // ahli | teman_sejawat
        $table->jsonb('ratings');
        $table->text('suggestion')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('design_reviews');
}
};
