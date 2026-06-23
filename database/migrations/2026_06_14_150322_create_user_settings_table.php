<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->onDelete('cascade');

            // ── Encryption Tab ──────────────────────────
            $table->string('default_algorithm')->default('quantum');
            // quantum | chaos | dna | hybrid
            $table->string('encryption_strength')->default('256');
            // 128 | 256 | 512
            $table->boolean('auto_encrypt')->default(true);
            $table->boolean('keep_original')->default(true);
            $table->string('output_format')->default('same');
            // same | png | jpg

            // ── Performance Tab ─────────────────────────
            $table->integer('parallel_processing')->default(4);
            // 1 | 2 | 4 | 8
            $table->integer('quality_speed')->default(70);
            // 0 (faster) to 100 (better quality)
            $table->boolean('gpu_acceleration')->default(true);

            // ── Privacy Tab ─────────────────────────────
            $table->boolean('anonymous_data_collection')->default(true);
            $table->boolean('auto_delete_originals')->default(true);
            $table->boolean('encrypt_metadata')->default(false);
            $table->integer('data_retention_days')->default(30);
            // 7 | 30 | 90 | 365 | 0 (forever)

            // ── Notifications Tab ────────────────────────
            $table->boolean('email_notifications')->default(true);
            $table->boolean('encryption_complete_alerts')->default(true);
            $table->boolean('security_alerts')->default(true);
            $table->boolean('product_newsletter')->default(false);
            $table->string('notification_frequency')->default('instant');
            // instant | daily | weekly

            // ── Advanced Tab ────────────────────────────
            $table->string('encryption_mode')->default('standard');
            // standard | cbc | ctr
            $table->string('key_rotation')->default('monthly');
            // never | weekly | monthly | yearly
            $table->boolean('detailed_logging')->default(false);
            $table->string('api_key')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};