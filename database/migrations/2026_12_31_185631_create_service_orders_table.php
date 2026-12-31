<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Base da ordem de serviço: a empresa dona e o destinatário, que é o cliente
     * ou o pré-cadastro, nunca os dois. Os demais campos e os status entram na #53.
     *
     * O CHECK só é criado no PostgreSQL: o SQLite não aceita incluí-lo depois de
     * criar a tabela, e o Blueprint não tem um método para ele.
     */
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained();
            $table->foreignId('client_pre_registration_id')->nullable()->constrained();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE service_orders ADD CONSTRAINT service_orders_single_recipient_check '
                .'CHECK (client_id IS NULL OR client_pre_registration_id IS NULL)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
