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
        Schema::create('motorcycles', function (Blueprint $table) {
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

            $table->string('suspectfirstname');
            $table->string('suspectlastname');
            $table->string('suspectmiddlename');
            $table->string('suspectgender');
            $table->string('suspectage');
            $table->string('suspectmaritalstatus');
            $table->string('suspectprovince');
            $table->string('suspectmunicipalitycity');
            $table->string('suspectbarangay');

            $table->string('brandmodel');
            $table->string('color');
            $table->string('plateno');
            $table->string('itemrecovered');
            $table->string('facts');
            $table->string('casestatus');
            $table->string('placeofincident');
            $table->string('dateofapprehension');

            $table->string('policeofficer');

            $table->string('crimecategory');
            $table->string('casetype');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
