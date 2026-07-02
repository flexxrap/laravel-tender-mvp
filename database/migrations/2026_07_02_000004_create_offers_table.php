<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('price', 12, 2);
            $table->text('comment')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
            $table->unique(['procurement_request_id', 'supplier_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
