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
        Schema::create('renter', function (Blueprint $table) {
    $table->id('renter_no');
    $table->string('first_name');
    $table->string('last_name');
    $table->string('address');
    $table->string('telephone_no');

    $table->string('preferred_type')->nullable();
    $table->string('preferred_location')->nullable();
    $table->decimal('max_rent', 10, 2);

    $table->unsignedBigInteger('staff_no');
$table->unsignedBigInteger('branch_no');


$table->foreign('staff_no')
      ->references('staff_no')
      ->on('staff')
      ->onDelete('cascade')
      ->onUpdate('cascade');

$table->foreign('branch_no')
      ->references('branch_no')
      ->on('branch_office')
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
        Schema::dropIfExists('renter');
    }
};
