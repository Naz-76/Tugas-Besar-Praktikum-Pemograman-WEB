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
        Schema::create('penimbangans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('balita_id'); 
            $table->foreign('balita_id')->references('id')->on('balitas')->onDelete('cascade');
            $table->date('tgl_timbang');
            $table->decimal('berat_badan', 5, 2); 
            $table->decimal('tinggi_badan', 5, 2); 
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penimbangans');
    }
};
