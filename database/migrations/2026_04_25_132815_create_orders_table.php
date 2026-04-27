<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('user_id');   // student
        $table->unsignedBigInteger('course_id'); // purchased course

        $table->string('order_id')->nullable();  // payment gateway order id
        $table->string('payment_id')->nullable(); // payment id

        $table->integer('amount'); // course price

        $table->string('status')->default('pending'); 
        // pending | success | failed

        $table->timestamps();

        // Foreign keys (optional but good)
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
