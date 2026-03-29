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
        Schema::create('projects', function (Blueprint $table) {
              $table->id();
        $table->string('titre');
        $table->text('description')->nullable();
        $table->date('date_debut')->nullable();
        $table->date('date_fin')->nullable();
        $table->enum('priorite', ['faible', 'moyenne', 'elevee'])->default('moyenne');
        $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
