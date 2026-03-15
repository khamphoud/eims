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
        Schema::create('emp_offerupranks', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date_up_rank');
            $table->date('date_offeruprank');
            $table->string('performance');
            $table->string('doc_offeruprank');
            $table->integer('rank_id')->unsigned();
            $table->integer('emp_id')->unsigned();
            $table->foreign('emp_id')->references('id')->on('employees')->onDelete('cascade');
            $table->boolean('r_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_offerupranks');
    }
};
