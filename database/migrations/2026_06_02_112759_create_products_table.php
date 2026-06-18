<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        
        // Məhsulu kateqoriyaya bağlayan xarici açar (Foreign Key)
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        
        $table->string('title');                  // Mebel adı
       $table->string('image')->nullable();                // Şəkil yolu (url və ya fayl adı)
        $table->decimal('price', 8, 2);           // Qiyməti
        $table->text('description')->nullable();  // Açıqlama (məcburi deyil)
        $table->boolean('is_featured')->default(false); // Əsas səhifədə xüsusi olaraq görünüb-görünməməsi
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
