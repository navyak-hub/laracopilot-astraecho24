<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->string('qr_token')->unique();
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending','confirmed','preparing','ready','picked_up','cancelled'])->default('pending');
            $table->enum('payment_method', ['upi','card','pay_at_counter'])->default('pay_at_counter');
            $table->enum('payment_status', ['pending','paid','failed'])->default('pending');
            $table->string('pickup_slot')->nullable(); // e.g. '12:00 PM - 12:15 PM'
            $table->timestamp('pickup_time')->nullable();
            $table->text('special_instructions')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};