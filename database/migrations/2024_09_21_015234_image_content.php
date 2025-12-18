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
        Schema::create('image_content', function (Blueprint $table) {
            $table->bigIncrements('id_image_content');
            $table->unsignedBigInteger('id_content');
            $table->string('image');
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();

            // Foreign key constraint
            $table->foreign('id_content')
                ->references('id_content')
                ->on('content')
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
