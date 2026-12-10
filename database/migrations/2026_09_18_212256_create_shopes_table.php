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
        Schema::create('shopes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->string('address');
            $table->string('time');
            $table->string('phone');
            $table->string('photo');
            $table->foreignId('city_id')->constrained();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopes');
    }
};
{{
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/mohannpdv/Multi-Vendor-E-Commerce-Store-Management-API.git
git push -u origin main}}