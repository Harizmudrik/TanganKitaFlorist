<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->char('province_id', 2)->nullable()->after('password');
            $table->char('regency_id', 4)->nullable()->after('province_id');
            $table->foreignId('religion_id')->nullable()->constrained('religions')->nullOnDelete()->after('regency_id');
            $table->text('address')->nullable()->after('religion_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['religion_id']);
            $table->dropColumn(['province_id', 'regency_id', 'religion_id', 'address']);
        });
    }
};
