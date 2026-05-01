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
        Schema::create('branch_office', function (Blueprint $table) {
    $table->bigIncrements('branch_no');
    $table->string('street');
    $table->string('area');
    $table->string('city');
    $table->string('postcode');
    $table->string('telephone_no');
    $table->string('fax_no')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_offices');
    }
};
