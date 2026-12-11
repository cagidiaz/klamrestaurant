<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulletinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->increments('id');
            $table->json('slug');
            $table->json('name');
            $table->json('text');
            $table->string('imagecover');
            $table->json('metatitle')->nullable();
            $table->json('metadescription')->nullable();
            $table->boolean('status')->unsigned()->nullable();
            $table->timestamp('published_at')->useCurrent();
            $table->timestamps();
        });
 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bulletins');
    }
}
