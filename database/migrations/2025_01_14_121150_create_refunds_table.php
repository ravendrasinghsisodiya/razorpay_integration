<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefundsTable extends Migration
{
    public function up()
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id(); // Automatically creates an auto-incrementing ID column
            $table->string('customer_name'); // Column for customer name
            $table->decimal('amount', 8, 2); // Column for the refund amount
            $table->string('status'); // Column for refund status (e.g., "Pending", "Completed")
            $table->timestamps(); // Automatically adds created_at and updated_at columns
        });
    }

    public function down()
    {
        Schema::dropIfExists('refunds');
    }
}
