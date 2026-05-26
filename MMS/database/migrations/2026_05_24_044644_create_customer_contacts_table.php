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
        Schema::create('customer_contacts', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('customer_id')
                  ->constrained()
                  ->onDelete('cascade');

            /**
             * Contact Person Details
             */

            // Contact Person
            $table->string('contact_person');

            // Designation
            $table->string('designation')
                  ->nullable();

            // Phone Number
            $table->string('phone_no')
                  ->nullable();

            // Mobile Number
            $table->string('mobile_no')
                  ->nullable();

            // Email ID
            $table->string('email_id')
                  ->nullable();

            /**
             * SMS Settings
             */

            // Send SMS For Report
            $table->boolean('send_sms_report')
                  ->default(0);

            // Send SMS For Invoice
            $table->boolean('send_sms_invoice')
                  ->default(0);

            /**
             * Email Settings
             */

            // Send Email For Report
            $table->boolean('send_email_report')
                  ->default(0);

            // Send Email For Invoice
            $table->boolean('send_email_invoice')
                  ->default(0);

            /**
             * Audit Fields
             */

            // Created By
            $table->unsignedBigInteger('created_by')
                  ->nullable();

            // Modified By
            $table->unsignedBigInteger('modified_by')
                  ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_contacts');
    }
};
