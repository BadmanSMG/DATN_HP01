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
        Schema::create('hangs', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->unsignedBigInteger('gia');
            $table->integer('so_luong');
            $table->string('hinh_anh')->nullable();
            $table->string('mo_ta')->nullable();
            // lien ket khóa ngoai tu 3 bang den voi hangs
             $table->foreignId('the_loai_id')->constrained('theloais')->onDelete('cascade');
            $table->foreignId('mau_id')->constrained('maus')->onDelete('cascade');
            $table->foreignId('kich_co_id')->constrained('kichcos')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hangs');
    }
};
