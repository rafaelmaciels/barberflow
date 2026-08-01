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
        Schema::table('services', function (Blueprint $table) {
            $table->decimal('comissao', 5, 2)->default(0)->after('valor'); // Ex: 50.00 para 50%
        });

        Schema::table('barbers', function (Blueprint $table) {
            $table->decimal('comissao_padrao', 5, 2)->default(0)->after('telefone'); // Caso o barbeiro tenha uma comissão fixa para todos os serviços
        });

        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('barber_id')->nullable()->after('id');
            $table->unsignedBigInteger('appointment_id')->nullable()->after('barber_id');
            
            // Relacionamentos (opcional para performance, mas bom)
            $table->foreign('barber_id')->references('id')->on('barbers')->nullOnDelete();
            $table->foreign('appointment_id')->references('id')->on('appointments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('comissao');
        });

        Schema::table('barbers', function (Blueprint $table) {
            $table->dropColumn('comissao_padrao');
        });

        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->dropForeign(['barber_id']);
            $table->dropForeign(['appointment_id']);
            $table->dropColumn(['barber_id', 'appointment_id']);
        });
    }
};
