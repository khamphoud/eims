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
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('id');
            $table->string('flname', 30);
            $table->integer('rank_id')->unsigned();
            $table->foreign('rank_id')->references('id')->on('ranks')->onDelete('cascade');
            $table->string('ethnicity', 10);
            $table->date('date_B');
            $table->date('date_R');
            $table->date('date_P');
            $table->date('date_S')->nullable();
            $table->date('date_up_rank');
            $table->string('num_up_rank', 15);
            $table->integer('dep_id')->unsigned();
            $table->foreign('dep_id')->references('id')->on('departments')->onDelete('cascade');
            $table->integer('unit_id')->unsigned();
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
            $table->integer('pop_id')->unsigned();
            $table->foreign('pop_id')->references('id')->on('position_phuks')->onDelete('cascade');
            $table->string('foreign_language', 50)->nullable();
            $table->string('rank_theory', 12)->nullable();
            $table->string('rank_culture', 3);
            $table->string('subject_name', 100)->nullable();
            $table->string('edu_rank', 12)->nullable();
            $table->string('school_name', 100)->nullable();
            $table->date('date_backup')->nullable();
            $table->date('date_perfect')->nullable();
            $table->date('date_Y');
            $table->date('date_W')->nullable();
            $table->string('status', 10);
            $table->string('B_village', 20);
            $table->string('B_district', 20);
            $table->string('B_province', 20);
            $table->string('C_village', 20);
            $table->string('C_district', 20);
            $table->string('C_province', 20);
            $table->string('image', 255);
            $table->string('CV', 255);
            $table->string('emp_status', 20);
            $table->string('gender', 1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
