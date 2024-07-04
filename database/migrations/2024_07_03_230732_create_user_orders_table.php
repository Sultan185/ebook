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
        Schema::create('user_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_num', 25)->nullable();
            $table->integer('type')->default(0);
            $table->integer('parent_id')->default(0);
            $table->integer('user_id')->default(0);
            $table->enum('status', ['new', 'working', 'delivering', 'delivered'])->default('new')->nullable();
            $table->enum('is_done', ['Y', 'N', 'canceled'])->default('N');
            $table->integer('store_id')->default(0);
            $table->enum('payment_type', ['cash_on_delivery', 'online_payment'])->nullable();
            $table->text('user_notes')->nullable();
            $table->string('payment_order_id', 45)->nullable();
            $table->string('order_total_price', 20)->default('0')->nullable();
            $table->integer('coupon_id')->default(0);
            $table->double('coupon_discount')->default(0);
            $table->string('price_move', 20)->default('0');
            $table->text('reason_if_cancel')->nullable();
            $table->string('steps', 25)->nullable();
            $table->date('deliver_date')->nullable();
            $table->time('deliver_time')->nullable();
            $table->integer('inbox_id')->default(0);
            $table->dateTime('date_arrive')->nullable();
            $table->boolean('is_rated')->default(0);
            $table->boolean('is_active')->default(1);
            $table->integer('lang')->default(0);
            $table->string('deleted_at', 100)->nullable();
            $table->timestamps();
            $table->string('user_ip', 15)->nullable();
            $table->string('user_pc_info', 250)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_orders');
    }
};
