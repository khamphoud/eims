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
        Schema::create('husband_wives', function (Blueprint $table) {
            $table->increments('id');
            $table->string('hwname', 30);
            $table->date('date_b');
            $table->string('ethicity', 10);
            $table->string('career', 15);
            $table->string('workplace', 50)->nullable();
            $table->string('num_marriage', 15);
            $table->date('date_marriage');
            $table->string('doc_marriage');
            $table->string('address');
            $table->string('hw_status', 15);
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
        Schema::dropIfExists('husband_wives');
    }
};
