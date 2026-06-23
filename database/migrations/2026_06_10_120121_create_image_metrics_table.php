<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('image_metrics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('image_id')
                ->constrained('images')
                ->onDelete('cascade');

            $table->float('entropy')->nullable();
            $table->float('npcr')->nullable();
            $table->float('uaci')->nullable();

            // Additional analysis metrics
            $table->float('mse')->nullable();
            $table->float('psnr')->nullable();
            $table->float('ssim')->nullable();

            // File size comparison
            $table->unsignedInteger('original_size_bytes')->nullable();
            $table->unsignedInteger('encrypted_size_bytes')->nullable();

            // Per-algorithm breakdown (optional, FYP analysis ke liye)
            $table->json('algorithm_metrics')->nullable();
            // Example: {"chaos":{"entropy":7.8},"dna":{"entropy":7.95}}

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('image_metrics');
    }
};
