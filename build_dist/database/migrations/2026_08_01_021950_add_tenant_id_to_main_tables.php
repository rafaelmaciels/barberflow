<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'users', 'barbers', 'services', 'appointments',
            'financial_transactions', 'blocked_times', 'business_hours'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'tenant_id')) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                    $table->index('tenant_id');
                }
            });
        }
        
        DB::table('settings')->insertOrIgnore([
            'key' => 'commission_mode',
            'value' => 'enabled_multi_professional'
        ]);
    }

    public function down(): void
    {
        $tables = [
            'users', 'barbers', 'services', 'appointments',
            'financial_transactions', 'blocked_times', 'business_hours'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'tenant_id')) {
                    $table->dropColumn('tenant_id');
                }
            });
        }
        
        DB::table('settings')->where('key', 'commission_mode')->delete();
    }
};
