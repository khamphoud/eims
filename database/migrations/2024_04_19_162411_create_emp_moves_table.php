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
        Schema::create('emp_moves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('from_dep')->unsigned();
            $table->integer('to_dep')->unsigned();
            $table->foreign('to_dep')->references('id')->on('departments')->onDelete('cascade');
            $table->string('doc_move');
            $table->integer('rank_id')->unsigned();
            $table->integer('emp_id')->unsigned();
            $table->foreign('emp_id')->references('id')->on('employees')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_moves');
    }
};
