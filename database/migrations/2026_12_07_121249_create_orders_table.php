<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        $table->string('order_code')->unique();

        // Data pelanggan tamu
        $table->string('customer_name');
        $table->string('whatsapp');
        $table->text('address');

        // Data transaksi
        $table->decimal('total', 12, 2)->default(0);
        $table->string('status')->default('pending');
        $table->string('payment_method')->nullable();
        $table->string('payment_status')->default('unpaid');
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}
};
