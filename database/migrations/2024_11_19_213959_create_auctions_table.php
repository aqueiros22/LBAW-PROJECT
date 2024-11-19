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
        Schema::create('auction', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('reserveprice', 10, 2)->check('reserveprice >= 1');
            $table->text('description_');
            $table->string('status_');
            $table->boolean('suspend_')->default(false);
            $table->date('startdate');
            $table->date('enddate')->check('enddate > startdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction');
    }
};
