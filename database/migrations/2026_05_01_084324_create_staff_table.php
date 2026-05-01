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
        Schema::create('staff', function (Blueprint $table) {
    $table->bigIncrements('staff_no');

    $table->string('first_name');
    $table->string('last_name');
    $table->string('address');
    $table->string('telephone_no');

    $table->enum('sex', ['Male','Female']);
    $table->date('date_of_birth');

    $table->string('NIN')->unique();

    $table->enum('position', ['Manager','Supervisor','Secretary','Staff']);

    $table->decimal('salary', 10, 2);
    $table->date('date_joined');

    $table->unsignedBigInteger('branch_no');
    $table->unsignedBigInteger('supervisor_staff_no')->nullable();

    // Foreign keys
    $table->foreign('branch_no')
          ->references('branch_no')
          ->on('branch_office')
          ->onDelete('cascade')
          ->onUpdate('cascade');    

    $table->foreign('supervisor_staff_no')
          ->references('staff_no')
          ->on('staff')
          ->onDelete('set null')
            ->onUpdate('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
