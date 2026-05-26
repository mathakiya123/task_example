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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('customer_code')
                  ->unique();

            // Customer Name
            $table->string('customer');

            // Address
            $table->text('address')
                  ->nullable();

            /**
             * Location Foreign Keys
             */

            // Country
            $table->foreignId('country_id')
                  ->constrained()
                  ->onDelete('cascade');

            // State
            $table->foreignId('state_id')
                  ->constrained()
                  ->onDelete('cascade');

            // City
            $table->foreignId('city_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Pin Code
            $table->string('pincode')
                  ->nullable();

            /**
             * Contact Details
             */

            // Phone
            $table->string('phone_no')
                  ->nullable();

            // Email
            $table->string('email')
                  ->nullable();

            // Website
            $table->string('web_address')
                  ->nullable();

            /**
             * Tax Details
             */

            // GSTIN
            $table->string('gstin', 15)
                  ->nullable();

            // PAN
            $table->string('pan', 10)
                  ->nullable();

            /**
             * Payment Terms
             */

            $table->string('payment_terms')
                  ->nullable();

            /**
             * Audit Fields
             */

            // Created By
            $table->unsignedBigInteger('created_by')
                  ->nullable();

            // Modified By
            $table->unsignedBigInteger('modified_by')
                  ->nullable();

            /**
             * Timestamps
             */

 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
