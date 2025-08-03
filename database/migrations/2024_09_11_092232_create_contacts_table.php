<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->string('firstName', 100)->nullable(false);
            $table->string('lastName', 100)->nullable(false);
            $table->string('email', 150)->nullable(false)->unique();
            $table->string('phone_number', 25)->nullable(false);
            $table->string('city', 100)->nullable(false);
            $table->string('postal_code', 50)->nullable(false);
            $table->string('house_address')->nullable(false);
            $table->string('user_type')->nullable(false);
            $table->string('property_consult')->nullable(false);
            $table->json('interested_in')->nullable(false);
            $table->json('problems')->nullable(false);
            $table->dateTime('appointment_schedule')->nullable(false);
            $table->text('notes')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('contacts');
    }
};
