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
        Schema::create('corrupted_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('maintenance_support_equipment')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('amount');
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('details')->nullable();
            $table->date('date');
            $table->text('cause');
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
        Schema::dropIfExists('corrupted_equipment');
    }
};
