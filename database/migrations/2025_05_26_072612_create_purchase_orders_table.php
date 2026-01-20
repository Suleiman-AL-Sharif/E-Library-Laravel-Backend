<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('maintenance_support_equipment')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('details')->nullable();
            $table->integer('value');
            $table->integer('amount');
            $table->boolean('managerConfirm')->default(false);
            $table->date('confirmDate')->nullable();
            $table->date('disbursement')->nullable();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_orders');
    }
};
