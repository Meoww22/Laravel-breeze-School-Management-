<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('class_rooms', function (Blueprint $table) {
        $table->string('grade')->nullable();
        $table->string('section')->nullable();
        $table->string('teacher')->nullable();
        $table->string('schedule')->nullable();
    });
}

public function down()
{
    Schema::table('class_rooms', function (Blueprint $table) {
        $table->dropColumn(['grade','section','teacher','schedule']);
    });
}

};
