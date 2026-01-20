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
        Schema::create('maintenance_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UM_id')->nullable()->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('itemName');
            $table->string('employeeName');
            $table->string('faultType');
            $table->text('description');
            $table->boolean('status')->default(false);
            $table->string('priority');
            $table->date('FDate')->nullable();
            $table->string('MNote');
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
        Schema::dropIfExists('maintenance_requirements');
    }
};
