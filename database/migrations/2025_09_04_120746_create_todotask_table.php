<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateToDoTaskTable extends Migration
{
    public function up()
    {
        Schema::create('ToDoTask', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->date('startdate')->nullable();
            $table->date('enddate')->nullable();
            // store the relative path (e.g. todofiles/abc.pdf)
            $table->string('fileupload');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ToDoTask');
    }
}
