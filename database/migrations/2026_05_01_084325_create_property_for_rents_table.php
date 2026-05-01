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
        Schema::create('property_for_rent', function (Blueprint $table) {
    $table->id('property_no');
    $table->string('street');
    $table->string('area');
    $table->string('city');
    $table->string('postcode');
    $table->string('property_type');
    $table->integer('no_of_rooms');
    $table->decimal('monthly_rent', 10, 2);

    $table->unsignedBigInteger('owner_no');
$table->unsignedBigInteger('branch_no');
$table->unsignedBigInteger('staff_no');

// Foreign keys
$table->foreign('owner_no')
      ->references('owner_no')
      ->on('owner')
      ->onDelete('cascade')
      ->onUpdate('cascade');

$table->foreign('branch_no')
      ->references('branch_no')
      ->on('branch_office')
      ->onDelete('cascade')
      ->onUpdate('cascade');

$table->foreign('staff_no')
      ->references('staff_no')
      ->on('staff')
      ->onDelete('cascade')
      ->onUpdate('cascade');    


    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_for_rent');
    }
};
