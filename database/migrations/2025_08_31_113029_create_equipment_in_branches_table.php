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
        Schema::create('equipment_in_branches', function (Blueprint $table) {
            $table->id();
             $table->foreignId('equipment_id')->constrained('maintenance_support_equipment')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('Branch_id')->constrained('branches')->cascadeOnDelete()->cascadeOnUpdate();
             $table->integer('amount');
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
        Schema::dropIfExists('equipment_in_branches');
    }
};
