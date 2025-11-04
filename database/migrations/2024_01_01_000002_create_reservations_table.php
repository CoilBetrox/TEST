<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('space_id');
            $table->uuid('user_id');
            $table->timestamp('start_time');
            $table->timestamp('end_time');
            $table->decimal('total_price', 10, 2);
            $table->string('status');
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};