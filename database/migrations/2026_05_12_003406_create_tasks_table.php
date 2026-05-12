<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fungsi ini dijalankan saat kamu mengetik 'php artisan migrate'
     */
    public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->boolean('is_completed')->default(false);
        $table->date('due_date')->nullable(); // Kolom tenggat waktu
        $table->string('category')->nullable(); // Kolom kategori
        $table->softDeletes(); // Ini perintah krusial yang akan membuat kolom 'deleted_at'
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     * Fungsi ini dijalankan saat kamu ingin membatalkan perubahan (rollback)
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};