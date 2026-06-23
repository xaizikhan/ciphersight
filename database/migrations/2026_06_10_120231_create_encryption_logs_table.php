<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encryption_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('image_id')
                  ->constrained('images')
                  ->onDelete('cascade');

            $table->enum('action', [
                'encrypt',
                'decrypt',
                'download',
                'delete'
            ]);

            $table->json('algorithms')->nullable();   // us waqt kaunse algorithms use hue
            $table->float('duration_seconds')->nullable();
            $table->string('ip_address', 45)->nullable();  // IPv4 + IPv6 support
            $table->string('status')->default('success');  // success | failed
            $table->text('error_message')->nullable();     // agar fail hua toh kyon

            $table->timestamp('created_at')->useCurrent();
            // updated_at nahi chahiye logs mein — logs change nahi hote
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encryption_logs');
    }
};