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
        Schema::create('notification_', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_auction')->constrained('auction')->onDelete('cascade');
            $table->foreignId('id_review')->nullable()->constrained('review')->onDelete('cascade');
            $table->foreignId('id_bid')->nullable()->constrained('bid')->onDelete('cascade');
            $table->date('date_')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->text('content');
            $table->boolean('done')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_');
    }
};
