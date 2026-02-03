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
        Schema::create('officers', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('middlename');
            $table->string('suffix');
            $table->string('gender');
            $table->string('dateofbirth');
            $table->string('contactnumber');
            $table->string('emailaddress');
            $table->string('status');

            $table->string('idnumber');
            $table->string('rank');

            $table->string('image');
            $table->string('emergencycontactperson');
            $table->string('emergencycontactnumber');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
