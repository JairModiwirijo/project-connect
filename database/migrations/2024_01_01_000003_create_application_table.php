<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if the table already exists (e.g. imported from an older SQL dump);
        // 2024_01_02_000000_align_legacy_tables adds any missing columns.
        if (Schema::hasTable('application')) {
            return;
        }

        Schema::create('application', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignment')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('motivation')->nullable();
            $table->string('status')->default('pending'); // pending | accepted | rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application');
    }
};
