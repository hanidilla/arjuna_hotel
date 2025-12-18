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
        Schema::create('content', function (Blueprint $table) {
            $table->bigIncrements('id_content');
            $table->string('title_content', 255);
            $table->unsignedBigInteger('id_category_content');
            $table->string('content', 255);
            $table->binary('image')->nullable(); // Menggunakan tipe BLOB
            $table->string('slug', 255);
            $table->string('price', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();

            // Foreign key constraint
            $table->foreign('id_category_content')
                ->references('id_category_content')
                ->on('category_content')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
