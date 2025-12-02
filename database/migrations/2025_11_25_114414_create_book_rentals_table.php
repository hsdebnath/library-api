<?php

use App\Enums\RentalStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('book_rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('restrict');
            $table->foreignId('book_id')->constrained()->onDelete('restrict');
            $table->timestamp('rented_at');
            $table->timestamp('due_date');
            $table->integer('extensions_count')->default(0);
            $table->timestamp('returned_at')->nullable();
            $table->enum('status', array_column(RentalStatus::cases(), 'value'))->default(RentalStatus::Active->value);
            $table->timestamps();

            $table->index('user_id');
            $table->index('book_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_rentals');
    }
};
