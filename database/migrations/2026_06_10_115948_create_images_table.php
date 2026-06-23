<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('original_name');
            $table->string('original_path');
            $table->string('encrypted_path')->nullable();
            $table->string('decrypted_path')->nullable();

            $table->json('algorithms_used'); // ["chaos","dna","quantum"]

            $table->enum('status', [
                'uploaded',
                'encrypting',
                'encrypted',
                'decrypting',
                'decrypted',
                'failed'
            ])->default('uploaded');

            $table->float('encryption_time')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
