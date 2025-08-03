<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('mission_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('mission_id');
            $table->foreign('mission_id')->references('id')->on('missions')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->string('title')->nullable();
            $table->text('short_description')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('mission_items');
    }
};
