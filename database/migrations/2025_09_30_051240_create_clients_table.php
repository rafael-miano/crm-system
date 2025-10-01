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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('c_first_name');
            $table->string('c_last_name');
            $table->string('email_address');
            $table->string('address');
            $table->string('postal_code');
            $table->string('business_name');
            $table->string('mailing_address')->nullable();
            $table->string('status')->nullable();
            $table->string('a_first_name');
            $table->string('a_last_name');
            $table->string('landline')->nullable();
            $table->string('mobile');
            $table->string('website')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('custom_price', 10, 2)->nullable();
            $table->string('support_level');
            $table->string('personal_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
