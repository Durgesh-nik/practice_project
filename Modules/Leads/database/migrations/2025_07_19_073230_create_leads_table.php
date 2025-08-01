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
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Primary key UUID');

            // Lead information
            $table->string('name', 128)->comment('The name of the lead/company');
            $table->string('contact_person', 64)->comment('Primary contact person name');
            $table->string('contact_person_role', 64)->nullable()->comment('Role of the contact person');
            $table->string('email', 128)->nullable()->comment('Email address of the lead');
            $table->string('phone', 16)->nullable()->comment('Phone number of the lead');
            $table->json('secondary_phone')->nullable()->comment('Secondary Phone number of the lead as json');
            $table->text('address')->nullable()->comment('Physical address of the lead');
            $table->softDeletes(); // Adds a `deleted_at` column
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('leads', function (Blueprint $table) {
            $table->dropSoftDeletes(); // Drop `deleted_at` column
        });

        Schema::dropIfExists('leads');
    }
};
