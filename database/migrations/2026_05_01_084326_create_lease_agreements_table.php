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
        Schema::create('lease_agreement', function (Blueprint $table) {
    $table->id('lease_no');

    $table->date('lease_start');
    $table->date('lease_end');
    $table->decimal('rent', 10, 2);
    $table->decimal('deposit', 10, 2);
    $table->integer('duration');
    $table->enum('deposit_paid', ['Yes', 'No']);
    $table->string('payment_method');

    $table->unsignedBigInteger('property_no');
$table->unsignedBigInteger('renter_no');
$table->unsignedBigInteger('staff_no');

// Foreign keys
$table->foreign('property_no')
      ->references('property_no')
      ->on('property_for_rent')
      ->onDelete('cascade')
      ->onUpdate('cascade');

$table->foreign('renter_no')
      ->references('renter_no')
      ->on('renter')
      ->onDelete('cascade')
      ->onUpdate('cascade');

$table->foreign('staff_no')
      ->references('staff_no')
      ->on('staff')
      ->onDelete('cascade')
      ->onUpdate('cascade');

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lease_agreement');
    }
};
