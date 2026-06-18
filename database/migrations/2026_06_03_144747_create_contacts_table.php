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
    Schema::create('contacts', function (Blueprint $table) {
        $table->id(); // Avtomatik artan unikal ID (1, 2, 3...)
        $table->string('name'); // Mesajı yazanın adı və soyadı
        $table->string('email'); // Mesajı yazanın e-poçt ünvanı
        $table->string('subject')->nullable(); // Mövzu (nullable - yəni məcburi deyil, boş qala bilər)
        $table->text('message'); // Real mesaj mətni (böyük mətnlər üçün text istifadə edirik)
        $table->boolean('is_read')->default(false); // Adminin bu mesajı oxuyub-oxumadığını bilmək üçün (standart olaraq oxunmayıb)
        $table->timestamps(); // created_at və updated_at (göndərilmə tarixi)
    });
}
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
