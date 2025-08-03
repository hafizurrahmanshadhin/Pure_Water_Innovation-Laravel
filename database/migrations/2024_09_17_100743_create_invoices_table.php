<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('transaction_id');
            $table->foreign(('transaction_id'))->references('id')->on('transactions')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->string('invoice_number')->unique();
            $table->dateTime('invoice_date');
            $table->decimal('total_amount', 10);
            $table->string('currency');
            $table->string('status')->default('pending'); // pending, paid, canceled, etc.
            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('invoices');
    }
};
