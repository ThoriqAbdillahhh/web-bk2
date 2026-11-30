<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revision_logs', function (Blueprint $table) {
            $table->id();
            $table->string('category', 30);
            $table->text('finding');
            $table->text('revision')->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_logs');
    }
};
