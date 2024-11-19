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
        Schema::create('auction_watchlist_user', function (Blueprint $table) {
            $table->foreignId('id_auction')->constrained('auction')->onDelete('cascade');
            $table->foreignId('id_watchlist')->constrained('watchlist')->onDelete('cascade');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->primary(['id_auction', 'id_watchlist', 'id_user']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_watchlist_user');
    }
};
