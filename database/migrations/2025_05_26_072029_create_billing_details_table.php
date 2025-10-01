<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('billing_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('payment_method')->nullable(); // e.g., bank transfer, PayPal
            $table->string('account_holder_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('expiry_year')->nullable();
            $table->string('expiry_month')->nullable();
            $table->string('cvc')->nullable();

            // Additional Order Info
            $table->string('order_number')->unique();
            $table->string('order_status')->default('Pending');
            $table->date('expected_delivery_date');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('billing_details');
    }
}

