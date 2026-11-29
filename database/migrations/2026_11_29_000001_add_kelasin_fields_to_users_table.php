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
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 100)->change();
            $table->string('email', 150)->change();
            $table->string('phone', 20)->nullable()->after('email');
            $table->enum('role', ['admin', 'student'])->default('student')->after('password');
            $table->enum('account_status', ['pending', 'approved', 'rejected'])->default('pending')->after('role');
            $table->text('rejection_reason')->nullable()->after('account_status');
            $table->foreignId('verified_by')->nullable()->after('rejection_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');

            $table->index(['role', 'account_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'account_status']);
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'phone',
                'role',
                'account_status',
                'rejection_reason',
                'verified_at',
            ]);
            $table->string('name')->change();
            $table->string('email')->change();
        });
    }
};
