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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('stock');

            // $table->unsignedInteger('category_id');
            // $table->foreign('category_id')->references('id')->on('item_categories')->onUpdate('cascade')->onDelete('cascade');

            //defaultnya terhubung sama tabel categories
            $table->foreignId('category_id')->constrained('item_categories'); //ekuivalen dengan 2 baris di atas
            //bakal bikin 2 kolom, yaitu kolom created_at dan updated_at pada tabel items
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
