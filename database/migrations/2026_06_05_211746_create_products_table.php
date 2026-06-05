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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // AUTOINCREMENT PRIMARY KEY id

            $table->string('name', 100); // VARCHAR(100) name
            $table->text('description')->nullable(); // TEXT NULLABLE description
            $table->decimal('price', 8, 2); // DECIMAL(8,2) price
            $table->integer('stock')->default(0); // INTEGER stock DEFAULT 0
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // FOREIGN KEY category_id REFERENCES categories(id) ON DELETE CASCADE
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
