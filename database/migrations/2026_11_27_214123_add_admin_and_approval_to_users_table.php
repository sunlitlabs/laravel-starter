<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Site administrator (sunlitlabs/foundation reads this column).
            $table->boolean('is_admin')->default(false)->after('password');
            // Null while an account waits for an admin's approval (registration mode "approval").
            $table->timestamp('approved_at')->nullable()->after('is_admin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'approved_at']);
        });
    }
};
