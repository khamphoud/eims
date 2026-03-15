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
        Schema::create('emp_studies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('num_send', 15);
            $table->date('date_send');
            $table->string('major', 100);
            $table->string('school_year', 10);
            $table->string('level_edu', 12);
            $table->string('system_edu', 10);
            $table->string('status_edu', 20);
            $table->string('scholarship', 15);
            $table->string('country', 20);
            $table->string('place_study', 100);
            $table->string('doc_send');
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
        Schema::dropIfExists('emp_studies');
    }
};
