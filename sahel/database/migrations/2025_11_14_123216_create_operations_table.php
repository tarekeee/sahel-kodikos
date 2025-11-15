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
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->onDelete('cascade');
            $table->foreignId('entity_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained("products")->onDelete('cascade');
            $table->decimal('total_price', 10, 2);
            $table->decimal('down_payment', 10, 2)->default(0);
            $table->integer('installment_count')->default(1);
            $table->date("date_first_installment");
            $table->date('sale_date');
            $table->enum('payment_method', ["cash","poste","bank"])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
