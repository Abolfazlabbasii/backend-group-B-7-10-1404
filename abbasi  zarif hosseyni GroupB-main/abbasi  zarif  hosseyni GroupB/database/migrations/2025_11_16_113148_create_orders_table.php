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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('shopping_cart');
            $table->string('order');
            $table->string('order_history');
            $table->enum('order_status' , [
                'pending'// 'در انتظار تایید '
                , 'confirmed' // 'تایید شده'
                , 'processing' // 'در حال اماده سازی'
                , 'shipped'  // 'ارسال شده'
                , 'delivered'  // 'تحویل داده شده'
                , 'cancelled' // 'لفو شده'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
