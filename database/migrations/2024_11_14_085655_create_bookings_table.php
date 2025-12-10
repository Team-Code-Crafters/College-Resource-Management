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
        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('bookingid');
            $table->unsignedBigInteger('resourceid')->nullable();
            $table->index('resourceid');
            $table->foreign('resourceid')->references('resourceid')->on('resources')->onDelete('cascade');
            $table->unsignedBigInteger('customerid')->nullable();
            $table->index('customerid');
            $table->foreign('customerid')->references('customerid')->on('customers')->onDelete('cascade');
            $table->date('bookingdate');
            $table->string('session');
            $table->date('requireddate');
            $table->string('purpose');
            $table->string('brochure');
            $table->unsignedBigInteger('departmentid')->nullable();

            $table->index('departmentid');
            $table->foreign('departmentid')->references('departmentid')->on('departments')->onDelete('cascade');
            $table->string('description');
            $table->string('status');
            $table->string('remark');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
