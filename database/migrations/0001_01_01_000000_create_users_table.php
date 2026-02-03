<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // -------------------------
        // USERS TABLE
        // -------------------------
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('phone', 20)->unique();
            $table->string('password', 255);
            $table->integer('level')->default(6);

            // Token dan waktu
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            // ✅ Merged directly here (no separate migration needed)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });

      Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
