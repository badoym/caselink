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
        Schema::create('methamphetamines', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('middlename');
            $table->string('gender');
            $table->string('age');
            $table->string('maritalstatus');
            $table->string('province');
            $table->string('municipalitycity');
            $table->string('barangay');

            $table->string('drugtype');
            $table->string('operationconducted');
            $table->string('drugquantity');
            $table->string('drugprice');
            $table->string('natureofinvolvement');
            $table->string('itemrecovered');
            $table->string('casestatus');
            $table->string('placeofincident');
            $table->string('dateofapprehension');

            $table->string('policeofficer');
            $table->string('crimecategory');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('methamphetamines');
    }
};
