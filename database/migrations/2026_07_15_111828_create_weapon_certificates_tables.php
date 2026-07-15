<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weapon_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weapon_id')->constrained()->cascadeOnDelete();
            $table->string('certificate_number')->unique();
            $table->date('issued_at');
            $table->date('expires_at');
            $table->string('status')->default('active');
            $table->string('issuing_authority')->nullable();
            $table->string('document_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('certificate_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weapon_certificate_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('alert_days');
            $table->timestamp('sent_at');
            $table->json('notified_users')->nullable();
            $table->timestamps();

            $table->unique(['weapon_certificate_id', 'alert_days']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('certificate_alerts');
        Schema::dropIfExists('weapon_certificates');
    }
};
