<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'mentor', 'peserta'])->default('peserta')->after('email');
            $table->boolean('is_active')->default(true)->after('role');
            $table->foreignId('mentor_id')->nullable()->after('is_active')->constrained('mentors')->nullOnDelete();

            $table->index(['role', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mentor_id']);
            $table->dropIndex(['role', 'is_active']);
            $table->dropColumn(['role', 'is_active', 'mentor_id']);
        });
    }
};
