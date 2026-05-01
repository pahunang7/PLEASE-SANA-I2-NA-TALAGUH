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
        Schema::create('viewing', function (Blueprint $table) {
            $table->id();
        

$table->foreignId('property_no')
      ->constrained('property_for_rent', 'property_no')
      ->cascadeOnDelete()
      ->cascadeOnUpdate();

$table->foreignId('renter_no')
      ->constrained('renter', 'renter_no')
      ->cascadeOnDelete()
      ->cascadeOnUpdate();

    $table->date('viewing_date');
    $table->text('comments')->nullable();

    
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viewing');
    }
};
