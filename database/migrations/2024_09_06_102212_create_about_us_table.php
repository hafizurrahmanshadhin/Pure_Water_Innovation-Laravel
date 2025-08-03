<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();
            $table->string('signature')->nullable();
            $table->string('company_name', 150)->nullable();
            $table->string('designation', 150)->nullable();
            $table->string('image')->nullable();
            $table->longText('description')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('about_us');
    }
};
