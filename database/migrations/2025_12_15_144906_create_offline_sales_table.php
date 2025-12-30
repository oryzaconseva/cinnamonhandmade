<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('offline_sales', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable(); // Nama pembeli (opsional)
            $table->string('item_name');                 // Nama barang yg dibeli
            $table->integer('quantity')->default(1);     // Jumlah barang
            $table->decimal('price', 15, 2);             // Harga per barang
            $table->decimal('total_price', 15, 2);       // Total (qty * price)
            $table->date('transaction_date');            // Tanggal transaksi
            $table->text('notes')->nullable();           // Catatan tambahan
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('offline_sales');
    }
};
